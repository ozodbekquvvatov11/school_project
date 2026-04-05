<?php

namespace App\Services\Exam;

use App\Models\Exam;
use App\Models\ParentModel;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Timetable;
use App\Notifications\Exam\ExamScheduledNotification;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Carbon\Carbon;

/**
 * Exam Service
 * 
 * Handles business logic for exam operations including:
 * - Listing exams with role-based filtering
 * - Creating, updating, and deleting exams
 * - Notifying students and parents about scheduled exams
 * 
 * @package App\Services\Exam
 */
class ExamService
{
    /**
     * Get a paginated list of exams with role-based filtering.
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function list(array $filters = []): LengthAwarePaginator
    {
        $query = Exam::with(['schoolClass', 'subject', 'academicYear']);
        $user = Auth::user();

        if ($user) {
            // Admin - sees all exams
            if ($user->role_id == 1) {
                // No filtering needed
            }
            // Teacher - sees exams for assigned classes
            elseif ($user->role_id == 2) {
                $teacher = Teacher::where('user_id', $user->id)->first();

                if ($teacher) {
                    $classIds = \App\Models\ClassSubjectTeacher::where('teacher_id', $teacher->id)
                        ->pluck('school_class_id')
                        ->filter()
                        ->unique()
                        ->toArray();

                    if (!empty($classIds)) {
                        $query->whereIn('school_class_id', $classIds);
                    } else {
                        $query->whereRaw('1 = 0');
                    }
                } else {
                    $query->whereRaw('1 = 0');
                }
            }
            // Student - sees exams for their own class
            elseif ($user->role_id == 4) {
                $student = Student::where('user_id', $user->id)->first();

                if ($student && $student->school_class_id) {
                    $query->where('school_class_id', $student->school_class_id);
                } else {
                    $query->whereRaw('1 = 0');
                }
            }
            // Parent - sees exams for their children's classes
            elseif ($user->role_id == 3) {
                $parent = ParentModel::where('user_id', $user->id)->first();

                if ($parent) {
                    $classIds = Student::where('parent_model_id', $parent->id)
                        ->whereNotNull('school_class_id')
                        ->pluck('school_class_id')
                        ->unique()
                        ->toArray();

                    if (!empty($classIds)) {
                        $query->whereIn('school_class_id', $classIds);
                    } else {
                        $query->whereRaw('1 = 0');
                    }
                } else {
                    $query->whereRaw('1 = 0');
                }
            }
        } else {
            $query->whereRaw('1 = 0');
        }

        // Apply UI filters
        $query->when(!empty($filters['school_class_id']), fn($q) => $q->where('school_class_id', $filters['school_class_id']))
            ->when(!empty($filters['subject_id']), fn($q) => $q->where('subject_id', $filters['subject_id']));

        $query->when(!empty($filters['search']), function ($q) use ($filters) {
            $search = $filters['search'];
            $q->where(function ($sq) use ($search) {
                $sq->where('name', 'like', "%{$search}%")
                    ->orWhereHas('schoolClass', fn($c) => $c->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('subject', fn($s) => $s->where('name', 'like', "%{$search}%"));
            });
        });

        return $query->orderBy('exam_date', 'desc')->paginate(15);
    }

    /**
     * Create a new exam and notify students and parents.
     *
     * @param array $data
     * @return Exam
     */
    public function create(array $data): Exam
    {
        $user = Auth::user();

        // Authorization check for teachers
        if ($user && $user->role_id == 2) {
            $teacher = Teacher::where('user_id', $user->id)->first();

            if (!$teacher) {
                abort(403, 'Access Denied: Teacher profile not found.');
            }

            $isAssigned = \App\Models\ClassSubjectTeacher::where('teacher_id', $teacher->id)
                ->where('school_class_id', $data['school_class_id'])
                ->exists();

            if (!$isAssigned) {
                abort(403, 'Access Denied: You can only schedule exams for classes you are assigned to.');
            }
        }

        $exam = Exam::create($data);

        $this->notifyExamScheduled($exam);

        return $exam;
    }

    /**
     * Update an existing exam.
     *
     * @param Exam $exam
     * @param array $data
     * @return Exam
     */
    public function update(Exam $exam, array $data): Exam
    {
        $user = Auth::user();

        if ($user && $user->role_id == 2) {
            $teacher = Teacher::where('user_id', $user->id)->first();

            if (!$teacher) {
                abort(403, 'Access Denied: Teacher profile not found.');
            }

            $validClasses = \App\Models\ClassSubjectTeacher::where('teacher_id', $teacher->id)
                ->pluck('school_class_id')
                ->filter()
                ->unique()
                ->toArray();

            if (!in_array((int)$exam->school_class_id, $validClasses)) {
                abort(403, 'Access Denied: You cannot edit exams for a class you do not teach.');
            }

            if (isset($data['school_class_id']) && $data['school_class_id'] != $exam->school_class_id) {
                if (!in_array((int)$data['school_class_id'], $validClasses)) {
                    abort(403, 'Access Denied: You cannot move this exam to a class you do not teach.');
                }
            }
        }

        $exam->update($data);

        return $exam;
    }

    /**
     * Delete an exam.
     *
     * @param Exam $exam
     * @return void
     */
    public function delete(Exam $exam): void
    {
        $user = Auth::user();

        if ($user && $user->role_id == 2) {
            $teacher = Teacher::where('user_id', $user->id)->first();

            if (!$teacher) {
                abort(403, 'Access Denied: Teacher profile not found.');
            }

            $validClasses = \App\Models\ClassSubjectTeacher::where('teacher_id', $teacher->id)
                ->pluck('school_class_id')
                ->filter()
                ->unique()
                ->toArray();

            if (!in_array((int)$exam->school_class_id, $validClasses)) {
                abort(403, 'Access Denied: You can only delete exams for classes you teach.');
            }
        }

        $exam->delete();
    }

    /**
     * Notify students and parents about a scheduled exam.
     *
     * @param Exam $exam
     * @return void
     */
    private function notifyExamScheduled(Exam $exam): void
    {
        $examDate = $exam->exam_date ? Carbon::parse($exam->exam_date)->format('M j, Y') : 'TBD';

        $students = Student::with(['user', 'parentModel.user'])
            ->where('school_class_id', $exam->school_class_id)
            ->get();

        $usersToNotify = collect();

        foreach ($students as $student) {
            if ($student->user) {
                $usersToNotify->push($student->user);
            }

            if ($student->parentModel && $student->parentModel->user) {
                $usersToNotify->push($student->parentModel->user);
            }
        }

        $usersToNotify = $usersToNotify->unique('id');

        if ($usersToNotify->isNotEmpty()) {
            try {
                Notification::send(
                    $usersToNotify,
                    new ExamScheduledNotification($exam->name, $examDate)
                );
            } catch (\Exception $e) {
                // Silent fail - notification failure should not break exam creation
            }
        }
    }
}