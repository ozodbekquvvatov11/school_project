<?php

namespace App\Policies\Student;

use App\Models\User;
use App\Models\Student;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Student Policy
 * 
 * Defines authorization rules for student operations.
 * Administrators and teachers have full access; students can view their own profile;
 * parents can view their children's profiles.
 * 
 * @package App\Policies\Student
 */
class StudentPolicy
{
    use HandlesAuthorization;

    /**
     * Determine if the user can view any students.
     * Administrators and teachers can view the student list.
     *
     * @param User $user
     * @return bool
     */
    public function viewAny(User $user): bool
    {
        return in_array((int)$user->role_id, [1, 2]);
    }

    /**
     * Determine if the user can view a specific student.
     *
     * @param User $user
     * @param Student $student
     * @return bool
     */
    public function view(User $user, Student $student): bool
    {
        $roleId = (int) $user->role_id;
        $userId = (int) $user->id;

        // Administrators and teachers can view any student
        if (in_array($roleId, [1, 2])) {
            return true;
        }

        // Students can view their own profile
        if ($userId === (int)$student->user_id) {
            return true;
        }

        // Parents can view their own children's profiles
        if ($roleId === 3 && $student->parent_model_id) {
            return \App\Models\ParentModel::where('id', $student->parent_model_id)
                ->where('user_id', $userId)
                ->exists();
        }

        return false;
    }

    /**
     * Determine if the user can create students.
     * Administrators and teachers can create students.
     *
     * @param User $user
     * @return bool
     */
    public function create(User $user): bool
    {
        return in_array((int)$user->role_id, [1, 2]);
    }

    /**
     * Determine if the user can update a student.
     * Administrators and teachers can update students.
     *
     * @param User $user
     * @param Student $student
     * @return bool
     */
    public function update(User $user, Student $student): bool
    {
        return in_array((int)$user->role_id, [1, 2]);
    }

    /**
     * Determine if the user can delete a student.
     * Administrators and teachers can delete students.
     *
     * @param User $user
     * @param Student $student
     * @return bool
     */
    public function delete(User $user, Student $student): bool
    {
        return in_array((int)$user->role_id, [1, 2]);
    }
}