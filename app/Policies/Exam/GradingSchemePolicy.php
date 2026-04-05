<?php

namespace App\Policies\Exam;

use App\Models\User;
use App\Models\GradingScheme;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Grading Scheme Policy
 * 
 * Defines authorization rules for grading scheme operations.
 * Administrators have full access; teachers can view grading schemes.
 * 
 * @package App\Policies\Exam
 */
class GradingSchemePolicy
{
    use HandlesAuthorization;

    /**
     * Determine if the user has super admin privileges.
     * Administrators are automatically granted all permissions.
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
     * Determine if the user can view any grading schemes.
     * Administrators and teachers can view grading schemes.
     *
     * @param User $user
     * @return bool
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role_id, [1, 2]);
    }

    /**
     * Determine if the user can view a specific grading scheme.
     * Administrators and teachers can view grading schemes.
     *
     * @param User $user
     * @param GradingScheme $scheme
     * @return bool
     */
    public function view(User $user, GradingScheme $scheme): bool
    {
        return in_array($user->role_id, [1, 2]);
    }

    /**
     * Determine if the user can create grading schemes.
     * Only administrators can create grading schemes.
     *
     * @param User $user
     * @return bool
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine if the user can update a grading scheme.
     * Only administrators can update grading schemes.
     *
     * @param User $user
     * @param GradingScheme $scheme
     * @return bool
     */
    public function update(User $user, GradingScheme $scheme): bool
    {
        return false;
    }

    /**
     * Determine if the user can delete a grading scheme.
     * Only administrators can delete grading schemes.
     *
     * @param User $user
     * @param GradingScheme $scheme
     * @return bool
     */
    public function delete(User $user, GradingScheme $scheme): bool
    {
        return false;
    }
}