<?php

namespace App\Policies\Curriculum;

use App\Models\User;
use App\Models\Subject;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Subject Policy
 * 
 * Defines authorization rules for subject operations.
 * Administrators have full access; all users can view subjects.
 * 
 * @package App\Policies\Curriculum
 */
class SubjectPolicy
{
    use HandlesAuthorization;

    /**
     * Determine if the user has super admin privileges.
     *
     * @param User $user
     * @return bool|null
     */
    public function before(User $user)
    {
        if ($user->role_id === 1) {
            return true;
        }

        return null;
    }

    /**
     * Determine if the user can view any subjects.
     * All authenticated users can view subjects.
     *
     * @param User $user
     * @return bool
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine if the user can view a specific subject.
     * All authenticated users can view subjects.
     *
     * @param User $user
     * @param Subject $subject
     * @return bool
     */
    public function view(User $user, Subject $subject): bool
    {
        return true;
    }

    /**
     * Determine if the user can create subjects.
     * Only administrators can create subjects.
     *
     * @param User $user
     * @return bool
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine if the user can update a subject.
     * Only administrators can update subjects.
     *
     * @param User $user
     * @param Subject $subject
     * @return bool
     */
    public function update(User $user, Subject $subject): bool
    {
        return false;
    }

    /**
     * Determine if the user can delete a subject.
     * Only administrators can delete subjects.
     *
     * @param User $user
     * @param Subject $subject
     * @return bool
     */
    public function delete(User $user, Subject $subject): bool
    {
        return false;
    }
}