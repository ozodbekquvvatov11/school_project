<?php

namespace App\Policies\Curriculum;

use App\Models\User;
use App\Models\ClassSubjectTeacher;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Class Subject Teacher Policy
 * 
 * Defines authorization rules for class-subject-teacher allocations.
 * Administrators have full access; teachers can view their own assignments.
 * 
 * @package App\Policies\Curriculum
 */
class ClassSubjectTeacherPolicy
{
    use HandlesAuthorization;

    /**
     * Determine if the user has super admin privileges.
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
     * Determine if the user can view any assignments.
     * Administrators and teachers can view assignments.
     *
     * @param User $user
     * @return bool
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role_id, [1, 2]);
    }

    /**
     * Determine if the user can view a specific assignment.
     * Teachers can only view their own assignments.
     *
     * @param User $user
     * @param ClassSubjectTeacher $assignment
     * @return bool
     */
    public function view(User $user, ClassSubjectTeacher $assignment): bool
    {
        if ($user->role_id === 2) {
            return $assignment->teacher_id === $user->teacher->id;
        }

        return false;
    }

    /**
     * Determine if the user can create assignments.
     * Only administrators can create assignments.
     *
     * @param User $user
     * @return bool
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine if the user can update an assignment.
     * Only administrators can update assignments.
     *
     * @param User $user
     * @param ClassSubjectTeacher $assignment
     * @return bool
     */
    public function update(User $user, ClassSubjectTeacher $assignment): bool
    {
        return false;
    }
}