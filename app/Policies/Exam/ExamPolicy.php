<?php

namespace App\Policies\Exam;

use App\Models\User;
use App\Models\Exam;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Exam Policy
 * 
 * Defines authorization rules for exam operations.
 * Administrators have full access; teachers can create, update, and delete exams.
 * All authenticated users can view exams.
 * 
 * @package App\Policies\Exam
 */
class ExamPolicy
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
     * Determine if the user can view any exams.
     * All authenticated users can view exams.
     *
     * @param User $user
     * @return bool
     */
    public function viewAny(User $user): bool
    {
        return in_array((int)$user->role_id, [1, 2, 3, 4]);
    }

    /**
     * Determine if the user can view a specific exam.
     * All authenticated users can view exams.
     *
     * @param User $user
     * @param Exam $exam
     * @return bool
     */
    public function view(User $user, Exam $exam): bool
    {
        return in_array((int)$user->role_id, [1, 2, 3, 4]);
    }

    /**
     * Determine if the user can create exams.
     * Teachers can create exams.
     *
     * @param User $user
     * @return bool
     */
    public function create(User $user): bool
    {
        return (int)$user->role_id === 2;
    }

    /**
     * Determine if the user can update an exam.
     * Teachers can update exams (service will verify ownership).
     *
     * @param User $user
     * @param Exam $exam
     * @return bool
     */
    public function update(User $user, Exam $exam): bool
    {
        return (int)$user->role_id === 2;
    }

    /**
     * Determine if the user can delete an exam.
     * Teachers can delete exams (service will verify ownership).
     *
     * @param User $user
     * @param Exam $exam
     * @return bool
     */
    public function delete(User $user, Exam $exam): bool
    {
        return (int)$user->role_id === 2;
    }
}