<?php

namespace App\Policies\Academic;

use App\Models\SchoolClass;
use App\Models\User;

/**
 * School Class Policy
 * 
 * Defines authorization rules for school class operations.
 * Administrators and teachers have access; other roles have view-only access.
 * 
 * @package App\Policies\Academic
 */
class SchoolClassPolicy
{
    /**
     * Check if the user has administrative privileges.
     * Administrators (role_id = 1) and teachers (role_id = 2) have full access.
     *
     * @param User $user
     * @return bool
     */
    protected function isAdmin(User $user): bool
    {
        return in_array($user->role_id, [1, 2]);
    }

    /**
     * Determine if the user can view any classes.
     *
     * @param User $user
     * @return bool
     */
    public function viewAny(User $user): bool
    {
        return (bool) $user->is_active;
    }

    /**
     * Determine if the user can view a specific class.
     *
     * @param User $user
     * @param SchoolClass $schoolClass
     * @return bool
     */
    public function view(User $user, SchoolClass $schoolClass): bool
    {
        return (bool) $user->is_active;
    }

    /**
     * Determine if the user can create classes.
     *
     * @param User $user
     * @return bool
     */
    public function create(User $user): bool
    {
        return $this->isAdmin($user);
    }

    /**
     * Determine if the user can update a class.
     *
     * @param User $user
     * @param SchoolClass $schoolClass
     * @return bool
     */
    public function update(User $user, SchoolClass $schoolClass): bool
    {
        return $this->isAdmin($user);
    }

    /**
     * Determine if the user can delete a class.
     *
     * @param User $user
     * @param SchoolClass $schoolClass
     * @return bool
     */
    public function delete(User $user, SchoolClass $schoolClass): bool
    {
        return $this->isAdmin($user);
    }
}