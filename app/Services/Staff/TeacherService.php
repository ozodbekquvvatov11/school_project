<?php

namespace App\Services\Staff;

use App\Models\ClassSubjectTeacher;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Teacher Service
 * 
 * Handles business logic for teacher operations including:
 * - Listing teachers with search
 * - Creating, updating, and deleting teachers
 * - Managing teacher assignments to classes and subjects
 * - User account management
 * 
 * @package App\Services\Staff
 */
class TeacherService
{
    /**
     * Get a paginated list of teachers with optional search.
     *
     * @param array $filters
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function list(array $filters = [])
    {
        return Teacher::with('user')
            ->when(!empty($filters['search']), function (Builder $query) use ($filters) {
                $search = $filters['search'];
                $query->where(function ($q) use ($search) {
                    $q->where('phone', 'like', "%{$search}%")
                        ->orWhere('qualification', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($u) use ($search) {
                            $u->where('full_name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(15);
    }

    /**
     * Create a new teacher with user account.
     *
     * @param array $data
     * @return Teacher
     */
    public function create(array $data): Teacher
    {
        return DB::transaction(function () use ($data) {
            $user = User::create([
                'full_name' => $data['full_name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role_id' => 2,
                'is_active' => true,
            ]);

            return Teacher::create(['user_id' => $user->id] + $data);
        });
    }

    /**
     * Update an existing teacher and their user account.
     *
     * @param Teacher $teacher
     * @param array $data
     * @return Teacher
     */
    public function update(Teacher $teacher, array $data): Teacher
    {
        return DB::transaction(function () use ($teacher, $data) {
            $teacher->update($data);

            if (isset($data['full_name']) || isset($data['email']) || isset($data['password'])) {
                $teacher->user->update([
                    'full_name' => $data['full_name'] ?? $teacher->user->full_name,
                    'email' => $data['email'] ?? $teacher->user->email,
                    'password' => isset($data['password']) ? Hash::make($data['password']) : $teacher->user->password,
                ]);
            }

            return $teacher;
        });
    }

    /**
     * Get class IDs assigned to a teacher.
     *
     * @param int $teacherId
     * @return array
     */
    public function getMyAssignedClasses(int $teacherId): array
    {
        return ClassSubjectTeacher::where('teacher_id', $teacherId)
            ->pluck('school_class_id')
            ->unique()
            ->values()
            ->toArray();
    }

    /**
     * Get subjects assigned to a teacher for a specific class.
     *
     * @param int $teacherId
     * @param int $classId
     * @return array
     */
    public function getAssignedSubjectsForClass(int $teacherId, int $classId): array
    {
        return ClassSubjectTeacher::where('teacher_id', $teacherId)
            ->where('school_class_id', $classId)
            ->with('subject')
            ->get()
            ->pluck('subject')
            ->filter()
            ->unique('id')
            ->values()
            ->toArray();
    }

    /**
     * Delete a teacher and their associated user account.
     *
     * @param Teacher $teacher
     * @return void
     */
    public function delete(Teacher $teacher): void
    {
        DB::transaction(function () use ($teacher) {
            $user = $teacher->user;
            $teacher->delete();

            if ($user) {
                $user->delete();
            }
        });
    }
}