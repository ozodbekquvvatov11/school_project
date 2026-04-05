<?php

namespace App\Policies\Academic;

use App\Models\User;
use App\Models\AcademicYear;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Academic Year Policy
 * 
 * Defines authorization rules for academic year operations.
 * Administrators have full access; other roles have restricted access.
 * 
 * @package App\Policies\Academic
 */
class AcademicYearPolicy
{
    use HandlesAuthorization;

    /**
     * Determine if the user has super admin privileges.
     * Administrators can perform any action.
     *
     * @param User $user
     * @param string $ability
     * @return bool|null
     */
    public function before(User $user, string $ability): ?bool
    {
        if ($user->role_id === 1) {
            return true;
        }

        return null;
    }

    /**
     * Determine if the user can view any academic years.
     *
     * @param User $user
     * @return bool
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine if the user can view a specific academic year.
     *
     * @param User $user
     * @param AcademicYear $academicYear
     * @return bool
     */
    public function view(User $user, AcademicYear $academicYear): bool
    {
        return true;
    }

    /**
     * Determine if the user can create academic years.
     * Only administrators can create (handled by before method).
     *
     * @param User $user
     * @return bool
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine if the user can update an academic year.
     * Only administrators can update (handled by before method).
     *
     * @param User $user
     * @param AcademicYear $academicYear
     * @return bool
     */
    public function update(User $user, AcademicYear $academicYear): bool
    {
        return false;
    }

    /**
     * Determine if the user can delete an academic year.
     * Only administrators can delete, and the year cannot be current.
     *
     * @param User $user
     * @param AcademicYear $academicYear
     * @return bool
     */
    public function delete(User $user, AcademicYear $academicYear): bool
    {
        return $user->role_id === 1 && !$academicYear->is_current;
    }
}