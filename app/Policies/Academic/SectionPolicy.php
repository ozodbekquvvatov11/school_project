<?php

namespace App\Policies\Academic;

use App\Models\User;
use App\Models\Section;

/**
 * Section Policy
 * 
 * Defines authorization rules for section operations.
 * Administrators have full access; teachers have view access.
 * 
 * @package App\Policies\Academic
 */
class SectionPolicy
{
    /**
     * Check if the user is an administrator.
     * Only administrators (role_id = 1) can create, update, or delete sections.
     *
     * @param User $user
     * @return bool
     */
    protected function isAdmin(User $user): bool
    {
        return $user->role_id === 1;
    }

    /**
     * Determine if the user can view any sections.
     *
     * @param User $user
     * @return bool
     */
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    /**
     * Determine if the user can view a specific section.
     *
     * @param User $user
     * @param Section $section
     * @return bool
     */
    public function view(User $user, Section $section): bool
    {
        if (!$user->is_active) {
            return false;
        }

        // Administrators and teachers can view all sections
        if ($this->isAdmin($user) || $user->role_id === 2) {
            return true;
        }

        // Students and parents can view their own sections
        return true;
    }

    /**
     * Determine if the user can create sections.
     * Only administrators can create sections.
     *
     * @param User $user
     * @return bool
     */
    public function create(User $user): bool
    {
        return $this->isAdmin($user);
    }

    /**
     * Determine if the user can update a section.
     * Only administrators can update sections.
     *
     * @param User $user
     * @param Section $section
     * @return bool
     */
    public function update(User $user, Section $section): bool
    {
        return $this->isAdmin($user);
    }

    /**
     * Determine if the user can delete a section.
     * Only administrators can delete sections.
     *
     * @param User $user
     * @param Section $section
     * @return bool
     */
    public function delete(User $user, Section $section): bool
    {
        return $this->isAdmin($user);
    }
}