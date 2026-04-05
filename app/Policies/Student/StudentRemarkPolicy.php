<?php

namespace App\Policies\Student;

use App\Models\User;
use App\Models\StudentRemark;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Student Remark Policy
 * 
 * Defines authorization rules for student remark operations.
 * Administrators have full access; teachers can view, create, and update their own remarks;
 * parents and students can only view non-private remarks.
 * 
 * @package App\Policies\Student
 */
class StudentRemarkPolicy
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
        if ($user->role_id === 1) {
            return true;
        }

        return null;
    }

    /**
     * Determine if the user can view a specific remark.
     *
     * @param User $user
     * @param StudentRemark $remark
     * @return bool
     */
    public function view(User $user, StudentRemark $remark): bool
    {
        // Teachers can view all remarks
        if ($user->role_id === 2) {
            return true;
        }

        // Parents and students can only view non-private remarks
        if (!$remark->is_private) {
            if ($user->role_id === 4) {
                return $user->id === $remark->student->user_id;
            }

            if ($user->role_id === 3) {
                return $user->parentProfile->id === $remark->student->parent_model_id;
            }
        }

        return false;
    }

    /**
     * Determine if the user can create remarks.
     * Only teachers can create remarks.
     *
     * @param User $user
     * @return bool
     */
    public function create(User $user): bool
    {
        return $user->role_id === 2;
    }

    /**
     * Determine if the user can update a remark.
     * Only the teacher who created the remark can update it.
     *
     * @param User $user
     * @param StudentRemark $remark
     * @return bool
     */
    public function update(User $user, StudentRemark $remark): bool
    {
        return $user->role_id === 2 && $remark->teacher_id === $user->teacher->id;
    }
}