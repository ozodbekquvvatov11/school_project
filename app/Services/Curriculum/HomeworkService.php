<?php

namespace App\Services\Curriculum;

use App\Models\Homework;
use App\Models\ParentModel;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Timetable;
use App\Notifications\Curriculum\HomeworkGradedNotification;
use App\Notifications\Curriculum\HomeworkSubmittedNotification;
use App\Notifications\Curriculum\NewHomeworkAssignedNotification;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

/**
 * Homework Service
 * 
 * Handles business logic for homework operations including:
 * - Listing homework with role-based filtering
 * - Creating, updating, and deleting homework
 * - File attachment management
 * - Notifying students and parents about homework
 * - Submitting and grading homework
 * 
 * @package App\Services\Curriculum
 */
class HomeworkService
{
    /**
     * Get a paginated list of homework with role-based filtering.
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function list(array $filters = []): LengthAwarePaginator
    {
        $query = Homework::with(['subject', 'schoolClass', 'section', 'teacher.user']);
        $user = Auth::user();

        if ($user) {
            // Teacher role - show homework for classes they teach
            if ($user->role_id == 2) {
                $teacher = Teacher::where('user_id', $user->id)->first();
                if ($teacher) {
                    $timetables = Timetable::where('teacher_id', $teacher->id)->get();
                    $sectionIds = $timetables->pluck('section_id')->filter()->unique()->toArray();
                    $classIds = $timetables->pluck('school_class_id')->filter()->unique()->toArray();

                    $query->where(function ($q) use ($sectionIds, $classIds, $teacher) {
                        if (!empty($sectionIds)) {
                            $q->whereIn('section_id', $sectionIds);
                        }
                        if (!empty($classIds)) {
                            $q->orWhereIn('school_class_id', $classIds);
                        }
                        $q->orWhere('teacher_id', $teacher->id);

                        if (empty($sectionIds) && empty($classIds)) {
                            $q->where('teacher_id', $teacher->id);
                        }
                    });
                } else {
                    $query->whereRaw('1 = 0');
                }
            }
            // Parent role - show homework for their children's classes
            elseif ($user->role_id == 3) {
                $parent = ParentModel::where('user_id', $user->id)->first();
                if ($parent) {
                    $students = Student::where('parent_model_id', $parent->id)->get();
                    $sectionIds = $students->pluck('section_id')->filter()->unique()->toArray();
                    $classIds = $students->pluck('school_class_id')->filter()->unique()->toArray();

                    $query->where(function ($q) use ($sectionIds, $classIds) {
                        if (!empty($sectionIds)) {
                            $q->whereIn('section_id', $sectionIds);
                        }
                        if (!empty($classIds)) {
                            $q->orWhereIn('school_class_id', $classIds);
                        }
                        if (empty($sectionIds) && empty($classIds)) {
                            $q->whereRaw('1 = 0');
                        }
                    });
                } else {
                    $query->whereRaw('1 = 0');
                }
            }
            // Student role - show homework for their own class
            elseif ($user->role_id == 4) {
                $student = Student::where('user_id', $user->id)->first();
                if ($student) {
                    $query->where(function ($q) use ($student) {
                        if ($student->section_id) {
                            $q->where('section_id', $student->section_id);
                        }
                        if ($student->school_class_id) {
                            $q->orWhere('school_class_id', $student->school_class_id);
                        }
                        if (!$student->section_id && !$student->school_class_id) {
                            $q->whereRaw('1 = 0');
                        }
                    });
                } else {
                    $query->whereRaw('1 = 0');
                }
            }
        }

        // Search filter
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                    ->orWhereHas('teacher.user', function ($t) use ($search) {
                        $t->where('full_name', 'LIKE', "%{$search}%")
                            ->orWhere('email', 'LIKE', "%{$search}%");
                    });
            });
        }

        $query->when(!empty($filters['school_class_id']), fn($q) => $q->where('school_class_id', $filters['school_class_id']))
            ->when(!empty($filters['section_id']), fn($q) => $q->where('section_id', $filters['section_id']))
            ->when(!empty($filters['teacher_id']), fn($q) => $q->where('teacher_id', $filters['teacher_id']))
            ->when(!empty($filters['subject_id']), fn($q) => $q->where('subject_id', $filters['subject_id']));

        return $query->latest()->paginate(15);
    }

    /**
     * Create a new homework assignment.
     *
     * @param array $data
     * @param mixed $file
     * @return Homework
     */
    public function create(array $data, $file = null): Homework
    {
        $user = Auth::user();

        if ($user && $user->role_id == 2) {
            $teacher = Teacher::where('user_id', $user->id)->first();
            $timetables = Timetable::where('teacher_id', $teacher->id)->get();

            $validSections = $timetables->pluck('section_id')->filter()->unique()->toArray();
            $validClasses = $timetables->pluck('school_class_id')->filter()->unique()->toArray();

            $reqClass = $data['school_class_id'] ?? null;
            $reqSection = $data['section_id'] ?? null;

            $isAuthorized = false;
            if ($reqSection && in_array($reqSection, $validSections)) {
                $isAuthorized = true;
            }
            if ($reqClass && in_array($reqClass, $validClasses)) {
                $isAuthorized = true;
            }
            if (!$reqSection && $reqClass && in_array($reqClass, $validClasses)) {
                $isAuthorized = true;
            }

            if (!$isAuthorized) {
                abort(403, 'Access Denied: You can only assign homework to classes you teach.');
            }

            $data['teacher_id'] = $teacher->id;
        }

        if ($file) {
            $path = Storage::disk('public')->putFile('homework_attachments', $file);
            $data['attachment_path'] = $path;
        }

        $homework = Homework::create($data);
        $this->notifyAssignment($homework);

        return $homework;
    }

    /**
     * Update an existing homework assignment.
     *
     * @param Homework $homework
     * @param array $data
     * @param mixed $file
     * @return Homework
     */
    public function update(Homework $homework, array $data, $file = null): Homework
    {
        $user = Auth::user();

        if ($user && $user->role_id == 2) {
            $teacher = Teacher::where('user_id', $user->id)->first();

            if ($homework->teacher_id !== $teacher->id) {
                $timetables = Timetable::where('teacher_id', $teacher->id)->get();
                $validSections = $timetables->pluck('section_id')->filter()->unique()->toArray();
                $validClasses = $timetables->pluck('school_class_id')->filter()->unique()->toArray();

                $currentlyAuthorized = false;
                if ($homework->section_id && in_array($homework->section_id, $validSections)) {
                    $currentlyAuthorized = true;
                }
                if ($homework->school_class_id && in_array($homework->school_class_id, $validClasses)) {
                    $currentlyAuthorized = true;
                }

                if (!$currentlyAuthorized) {
                    abort(403, 'Access Denied: You cannot edit homework for a class you do not teach.');
                }
            }
        }

        $foreignKeys = ['school_class_id', 'section_id', 'subject_id', 'teacher_id'];
        foreach ($foreignKeys as $key) {
            if (!isset($data[$key]) || empty($data[$key]) || $data[$key] === 'null' || $data[$key] === 'undefined') {
                unset($data[$key]);
            }
        }

        if ($file) {
            if ($homework->attachment_path && Storage::disk('public')->exists($homework->attachment_path)) {
                Storage::disk('public')->delete($homework->attachment_path);
            }
            $path = $file->store('homework_attachments', 'public');
            $data['attachment_path'] = $path;
        }

        $homework->update($data);

        return $homework;
    }

    /**
     * Delete a homework assignment.
     *
     * @param Homework $homework
     * @return void
     */
    public function delete(Homework $homework): void
    {
        $user = Auth::user();

        if ($user && $user->role_id == 2) {
            $teacher = Teacher::where('user_id', $user->id)->first();
            if ($homework->teacher_id !== $teacher->id) {
                abort(403, 'Access Denied: You can only delete homework you created.');
            }
        }

        if ($homework->attachment_path && Storage::disk('public')->exists($homework->attachment_path)) {
            Storage::disk('public')->delete($homework->attachment_path);
        }

        $homework->delete();
    }

    /**
     * Notify students and parents about a new homework assignment.
     *
     * @param Homework $homework
     * @return void
     */
    private function notifyAssignment(Homework $homework): void
    {
        $homework->load('subject');
        $subjectName = $homework->subject->name ?? 'Subject';
        $dueDate = $homework->due_date ? Carbon::parse($homework->due_date)->format('M j, Y') : 'No Deadline';

        $query = Student::with(['user', 'parentModel.user'])
            ->where('school_class_id', $homework->school_class_id);

        if (!empty($homework->section_id)) {
            $query->where('section_id', $homework->section_id);
        }

        $students = $query->get();
        $usersToNotify = collect();

        foreach ($students as $student) {
            if ($student->user) {
                $usersToNotify->push($student->user);
            }
            if ($student->parentModel?->user) {
                $usersToNotify->push($student->parentModel->user);
            }
        }

        $usersToNotify = $usersToNotify->unique('id');

        if ($usersToNotify->isNotEmpty()) {
            Notification::send(
                $usersToNotify,
                new NewHomeworkAssignedNotification($homework->title, $subjectName, $dueDate)
            );
        }
    }

    /**
     * Notify teacher when a student submits homework.
     *
     * @param Homework $homework
     * @param Student $student
     * @return void
     */
    public function submitHomework(Homework $homework, Student $student): void
    {
        $homework->load('teacher.user');

        if ($homework->teacher?->user) {
            $studentName = $student->user?->full_name ?? $student->user?->name ?? 'A student';
            $homework->teacher->user->notify(
                new HomeworkSubmittedNotification($studentName, $homework->title)
            );
        }
    }

    /**
     * Notify student and parent when homework is graded.
     *
     * @param Homework $homework
     * @param Student $student
     * @param mixed $grade
     * @return void
     */
    public function gradeHomework(Homework $homework, Student $student, $grade): void
    {
        $homework->load('subject');
        $subjectName = $homework->subject->name ?? 'Subject';

        if ($student->user) {
            $student->user->notify(
                new HomeworkGradedNotification($homework->title, $subjectName, $grade)
            );
        }

        if ($student->parentModel?->user) {
            $student->parentModel->user->notify(
                new HomeworkGradedNotification($homework->title, $subjectName, $grade)
            );
        }
    }
}