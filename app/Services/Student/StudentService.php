<?php

namespace App\Services\Student;

use App\Http\Resources\Student\StudentResource;
use App\Models\ParentModel;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

/**
 * Student Service
 * 
 * Handles business logic for student operations including:
 * - Listing students with role-based filtering
 * - Creating, updating, and deleting students
 * - Managing student-user relationships
 * - Managing parent-student relationships
 * - Security locks for teacher access
 * 
 * @package App\Services\Student
 */
class StudentService
{
    /**
     * Get a paginated list of students with role-based filtering.
     *
     * @param array $filters
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function list(array $filters = [])
    {
        $query = Student::with(['user', 'schoolClass', 'section', 'parentModel.user']);

        $user = Auth::user();

        // Teachers can only see students in their assigned classes
        if ($user && $user->role_id == 2) {
            $teacher = \App\Models\Teacher::where('user_id', $user->id)->first();

            if ($teacher) {
                $timetables = \App\Models\Timetable::where('teacher_id', $teacher->id)->get();
                $sectionIds = $timetables->pluck('section_id')->filter()->unique()->toArray();
                $classIds = $timetables->pluck('school_class_id')->filter()->unique()->toArray();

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

        // Apply filters
        if (!empty($filters['section_id'])) {
            $query->where('section_id', $filters['section_id']);
        }

        if (!empty($filters['school_class_id'])) {
            $query->where('school_class_id', $filters['school_class_id']);
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('phone', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($u) use ($search) {
                        $u->where('full_name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        $perPage = $filters['per_page'] ?? 15;

        return StudentResource::collection($query->latest()->paginate($perPage));
    }

    /**
     * Create a new student with user account and parent linking.
     *
     * @param array $data
     * @return StudentResource
     */
    public function create(array $data)
    {
        $user = Auth::user();

        // Verify teacher has permission to add students to this class
        if ($user && $user->role_id == 2) {
            $teacher = \App\Models\Teacher::where('user_id', $user->id)->first();
            $timetables = \App\Models\Timetable::where('teacher_id', $teacher->id)->get();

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
                abort(403, 'Access Denied: You can only add students to classes you teach.');
            }
        }

        return DB::transaction(function () use ($data) {
            $parentId = null;

            // Create or find parent
            if (!empty($data['parent_email']) && !empty($data['parent_name'])) {
                $parentUser = User::firstOrCreate(
                    ['email' => $data['parent_email']],
                    [
                        'full_name' => $data['parent_name'],
                        'password' => Hash::make($data['parent_password'] ?? 'password123'),
                        'role_id' => 3,
                        'is_active' => true,
                    ]
                );

                $parentProfile = ParentModel::firstOrCreate(
                    ['user_id' => $parentUser->id],
                    [
                        'phone' => $data['parent_phone'] ?? null,
                        'relationship' => $data['parent_relation'] ?? 'Guardian',
                    ]
                );
                $parentId = $parentProfile->id;
            }

            // Create student user account
            $user = User::create([
                'full_name' => $data['full_name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role_id' => 4,
                'is_active' => true,
            ]);

            // Create student record
            $student = Student::create([
                'user_id' => $user->id,
                'parent_model_id' => $parentId,
                'school_class_id' => $data['school_class_id'],
                'section_id' => $data['section_id'] ?? null,
                'gender' => $data['gender'],
                'birth_date' => $data['birth_date'],
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
                'avatar' => $data['avatar'] ?? null,
                'status' => 'active',
            ]);

            $student->load(['schoolClass', 'section', 'parentModel.user']);

            return new StudentResource($student);
        });
    }

    /**
     * Update an existing student.
     *
     * @param Student $student
     * @param array $data
     * @return StudentResource
     */
    public function update(Student $student, array $data)
    {
        $user = Auth::user();

        // Verify teacher has permission to edit this student
        if ($user && $user->role_id == 2) {
            $teacher = \App\Models\Teacher::where('user_id', $user->id)->first();
            $timetables = \App\Models\Timetable::where('teacher_id', $teacher->id)->get();

            $validSections = $timetables->pluck('section_id')->filter()->unique()->toArray();
            $validClasses = $timetables->pluck('school_class_id')->filter()->unique()->toArray();

            $currentlyAuthorized = false;
            if ($student->section_id && in_array($student->section_id, $validSections)) {
                $currentlyAuthorized = true;
            }
            if ($student->school_class_id && in_array($student->school_class_id, $validClasses)) {
                $currentlyAuthorized = true;
            }

            if (!$currentlyAuthorized) {
                abort(403, 'Access Denied: You cannot edit a student from a class you do not teach.');
            }

            $newClass = $data['school_class_id'] ?? $student->school_class_id;
            $newSection = $data['section_id'] ?? $student->section_id;

            $targetAuthorized = false;
            if ($newSection && in_array($newSection, $validSections)) {
                $targetAuthorized = true;
            }
            if ($newClass && in_array($newClass, $validClasses)) {
                $targetAuthorized = true;
            }

            if (!$targetAuthorized) {
                abort(403, 'Access Denied: You cannot transfer a student to a class you do not teach.');
            }
        }

        return DB::transaction(function () use ($student, $data) {
            // Update student user account
            $userData = [];
            if (!empty($data['full_name'])) {
                $userData['full_name'] = $data['full_name'];
            }
            if (!empty($data['email'])) {
                $userData['email'] = $data['email'];
            }
            if (!empty($data['password'])) {
                $userData['password'] = Hash::make($data['password']);
            }

            if ($student->user && !empty($userData)) {
                $student->user->update($userData);
            }

            // Update or create parent
            $parentId = $student->parent_model_id;

            if (!empty($data['parent_email']) && !empty($data['parent_name'])) {
                $parentUser = User::firstOrCreate(
                    ['email' => $data['parent_email']],
                    [
                        'full_name' => $data['parent_name'],
                        'password' => Hash::make($data['parent_password'] ?? 'password123'),
                        'role_id' => 3,
                        'is_active' => true,
                    ]
                );

                if (!empty($data['parent_password'])) {
                    $parentUser->update(['password' => Hash::make($data['parent_password'])]);
                }

                $parentProfile = ParentModel::updateOrCreate(
                    ['user_id' => $parentUser->id],
                    [
                        'phone' => $data['parent_phone'] ?? null,
                        'relationship' => $data['parent_relation'] ?? 'Guardian',
                    ]
                );
                $parentId = $parentProfile->id;
            }

            // Clean up IDs
            $classId = isset($data['school_class_id']) ? $data['school_class_id'] : $student->school_class_id;
            if (in_array($classId, ['null', 'undefined', '', null], true)) {
                $classId = null;
            }

            $sectionId = isset($data['section_id']) ? $data['section_id'] : $student->section_id;
            if (in_array($sectionId, ['null', 'undefined', '', null], true)) {
                $sectionId = null;
            }

            // Update student profile
            $studentData = [
                'school_class_id' => $classId,
                'section_id' => $sectionId,
                'parent_model_id' => $parentId,
                'gender' => !empty($data['gender']) ? $data['gender'] : $student->gender,
                'birth_date' => !empty($data['birth_date']) ? $data['birth_date'] : $student->birth_date,
                'phone' => $data['phone'] ?? $student->phone,
                'address' => $data['address'] ?? $student->address,
            ];

            if (isset($data['avatar'])) {
                if ($student->avatar) {
                    Storage::disk('public')->delete($student->avatar);
                }
                $studentData['avatar'] = $data['avatar'];
            }

            $student->update($studentData);

            return new StudentResource($student->refresh()->load(['schoolClass', 'section', 'parentModel.user']));
        });
    }

    /**
     * Delete a student and their associated user account.
     *
     * @param Student $student
     * @return void
     */
    public function delete(Student $student): void
    {
        $user = Auth::user();

        // Verify teacher has permission to delete this student
        if ($user && $user->role_id == 2) {
            $teacher = \App\Models\Teacher::where('user_id', $user->id)->first();
            $timetables = \App\Models\Timetable::where('teacher_id', $teacher->id)->get();

            $validSections = $timetables->pluck('section_id')->filter()->unique()->toArray();
            $validClasses = $timetables->pluck('school_class_id')->filter()->unique()->toArray();

            $isAuthorized = false;
            if ($student->section_id && in_array($student->section_id, $validSections)) {
                $isAuthorized = true;
            }
            if ($student->school_class_id && in_array($student->school_class_id, $validClasses)) {
                $isAuthorized = true;
            }

            if (!$isAuthorized) {
                abort(403, 'Access Denied: You cannot delete a student from a class you do not teach.');
            }
        }

        DB::transaction(function () use ($student) {
            if ($student->avatar) {
                Storage::disk('public')->delete($student->avatar);
            }

            $user = $student->user;
            
            // Delete student record
            $student->forceDelete();

            // Delete associated user account if it exists
            if ($user) {
                $user->forceDelete();
            }
        });
    }
}