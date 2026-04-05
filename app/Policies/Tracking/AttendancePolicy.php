<?php

namespace App\Policies\Tracking;

use App\Models\Attendance;
use App\Models\User;
use App\Models\Student;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Attendance Policy
 * 
 * Defines authorization rules for attendance operations.
 * Administrators and teachers have full access; students can view their own attendance;
 * parents can view their children's attendance.
 * 
 * @package App\Policies\Tracking
 */
class AttendancePolicy
{
    use HandlesAuthorization;

    /**
     * Determine if the user can view any attendance records.
     * Administrators and teachers can view attendance lists.
     *
     * @param User $user
     * @return bool
     */
    public function viewAny(User $user): bool
    {
        return in_array((int)$user->role_id, [1, 2]);
    }

    /**
     * Determine if the user can view a specific attendance record.
     *
     * @param User $user
     * @param Attendance $attendance
     * @return bool
     */
    public function view(User $user, Attendance $attendance): bool
    {
        $roleId = (int)$user->role_id;
        $userId = (int)$user->id;

        // Administrators and teachers can view any attendance record
        if (in_array($roleId, [1, 2])) {
            return true;
        }

        // Students can view their own attendance records
        if ($roleId === 4 && $attendance->student) {
            return (int)$attendance->student->user_id === $userId;
        }

        // Parents can view their children's attendance records
        if ($roleId === 3 && $attendance->student && $attendance->student->parent_model_id) {
            return \App\Models\ParentModel::where('id', $attendance->student->parent_model_id)
                ->where('user_id', $userId)
                ->exists();
        }

        return false;
    }

    /**
     * Determine if the user can create attendance records.
     * Administrators and teachers can mark attendance.
     *
     * @param User $user
     * @return bool
     */
    public function create(User $user): bool
    {
        return in_array((int)$user->role_id, [1, 2]);
    }

    /**
     * Determine if the user can update an attendance record.
     * Administrators and teachers can update attendance.
     *
     * @param User $user
     * @param Attendance $attendance
     * @return bool
     */
    public function update(User $user, Attendance $attendance): bool
    {
        return in_array((int)$user->role_id, [1, 2]);
    }

    /**
     * Determine if the user can delete an attendance record.
     * Only administrators can delete attendance records.
     *
     * @param User $user
     * @param Attendance $attendance
     * @return bool
     */
    public function delete(User $user, Attendance $attendance): bool
    {
        return (int)$user->role_id === 1;
    }
}