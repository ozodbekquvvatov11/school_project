<?php

namespace App\Policies\Staff;

use App\Models\User;
use App\Models\Teacher;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Teacher Policy
 * 
 * Defines authorization rules for teacher operations.
 * Administrators have full access; teachers can view their own profile.
 * 
 * @package App\Policies\Staff
 */
class TeacherPolicy
{
    use HandlesAuthorization;

    /**
     * Determine if the user can view any teachers.
     * Administrators can view all teachers.
     *
     * @param User $user
     * @return bool
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role_id, [1]);
    }

    /**
     * Determine if the user can view a specific teacher.
     * Administrators can view any teacher; teachers can view their own profile.
     *
     * @param User $user
     * @param Teacher $teacher
     * @return bool
     */
    public function view(User $user, Teacher $teacher): bool
    {
        return $user->role_id === 1 || $user->id === $teacher->user_id;
    }

    /**
     * Determine if the user can create teachers.
     * Only administrators can create teachers.
     *
     * @param User $user
     * @return bool
     */
    public function create(User $user): bool
    {
        return $user->role_id === 1;
    }

    /**
     * Determine if the user can update a teacher.
     * Only administrators can update teachers.
     *
     * @param User $user
     * @param Teacher $teacher
     * @return bool
     */
    public function update(User $user, Teacher $teacher): bool
    {
        return $user->role_id === 1;
    }

    /**
     * Determine if the user can delete a teacher.
     * Only administrators can delete teachers.
     *
     * @param User $user
     * @param Teacher $teacher
     * @return bool
     */
    public function delete(User $user, Teacher $teacher): bool
    {
        return $user->role_id === 1;
    }
}