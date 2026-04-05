<?php

namespace App\Policies\Curriculum;

use App\Models\User;
use App\Models\Homework;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Homework Policy
 * 
 * Defines authorization rules for homework operations.
 * Administrators have full access; teachers can create, update, and delete homework.
 * All authenticated users can view homework.
 * 
 * @package App\Policies\Curriculum
 */
class HomeworkPolicy
{
    use HandlesAuthorization;

    /**
     * Determine if the user has super admin privileges.
     * Administrators are automatically granted all permissions.
     *
     * @param User $user
     * @param string $ability
     * @return bool|null
     */
    public function before(User $user, $ability)
    {
        if ((int)$user->role_id === 1) {
            return true;
        }

        return null;
    }

    /**
     * Determine if the user can view any homework.
     * All authenticated users can view homework.
     *
     * @param User $user
     * @return bool
     */
    public function viewAny(User $user): bool
    {
        return in_array((int)$user->role_id, [1, 2, 3, 4]);
    }

    /**
     * Determine if the user can view a specific homework assignment.
     * All authenticated users can view homework.
     *
     * @param User $user
     * @param Homework $homework
     * @return bool
     */
    public function view(User $user, Homework $homework): bool
    {
        return in_array((int)$user->role_id, [1, 2, 3, 4]);
    }

    /**
     * Determine if the user can create homework.
     * Teachers can create homework.
     *
     * @param User $user
     * @return bool
     */
    public function create(User $user): bool
    {
        return (int)$user->role_id === 2;
    }

    /**
     * Determine if the user can update homework.
     * Teachers can update homework (service will verify ownership).
     *
     * @param User $user
     * @param Homework $homework
     * @return bool
     */
    public function update(User $user, Homework $homework): bool
    {
        return (int)$user->role_id === 2;
    }

    /**
     * Determine if the user can delete homework.
     * Teachers can delete homework (service will verify ownership).
     *
     * @param User $user
     * @param Homework $homework
     * @return bool
     */
    public function delete(User $user, Homework $homework): bool
    {
        return (int)$user->role_id === 2;
    }
}