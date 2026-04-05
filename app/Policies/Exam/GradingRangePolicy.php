<?php

namespace App\Policies\Exam;

use App\Models\User;
use App\Models\GradingRange;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Grading Range Policy
 * 
 * Defines authorization rules for grading range operations.
 * Administrators have full access; all users can view grading ranges.
 * 
 * @package App\Policies\Exam
 */
class GradingRangePolicy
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
     * Determine if the user can view any grading ranges.
     * All authenticated users can view grading ranges.
     *
     * @param User $user
     * @return bool
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine if the user can view a specific grading range.
     * All authenticated users can view grading ranges.
     *
     * @param User $user
     * @param GradingRange $gradingRange
     * @return bool
     */
    public function view(User $user, GradingRange $gradingRange): bool
    {
        return true;
    }

    /**
     * Determine if the user can create grading ranges.
     * Only administrators can create grading ranges.
     *
     * @param User $user
     * @return bool
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine if the user can update a grading range.
     * Only administrators can update grading ranges.
     *
     * @param User $user
     * @param GradingRange $gradingRange
     * @return bool
     */
    public function update(User $user, GradingRange $gradingRange): bool
    {
        return false;
    }

    /**
     * Determine if the user can delete a grading range.
     * Only administrators can delete grading ranges.
     *
     * @param User $user
     * @param GradingRange $gradingRange
     * @return bool
     */
    public function delete(User $user, GradingRange $gradingRange): bool
    {
        return false;
    }
}