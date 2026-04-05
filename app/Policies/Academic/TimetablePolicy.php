<?php

namespace App\Policies\Academic;

use App\Models\User;
use App\Models\Timetable;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Timetable Policy
 * 
 * Defines authorization rules for timetable operations.
 * Administrators have full access; teachers can view sections and their own schedule;
 * students can view their own section; parents can view their children's sections.
 * 
 * @package App\Policies\Academic
 */
class TimetablePolicy
{
    use HandlesAuthorization;

    /**
     * Determine if the user can view a specific section's timetable.
     *
     * @param User $user
     * @param int $sectionId
     * @return bool
     */
    public function viewSection(User $user, int $sectionId): bool
    {
        // Administrators and teachers can view any section
        if ($user->role_id === 1 || $user->role_id === 2) {
            return true;
        }

        // Students can only view their own section
        if ($user->role_id === 4) {
            return $user->student && $user->student->section_id === $sectionId;
        }

        // Parents can view sections where their children are enrolled
        if ($user->role_id === 3) {
            return $user->parent->students()->where('section_id', $sectionId)->exists();
        }

        return false;
    }

    /**
     * Determine if the user can view a specific teacher's timetable.
     *
     * @param User $user
     * @param int $teacherId
     * @return bool
     */
    public function viewTeacher(User $user, int $teacherId): bool
    {
        // Administrators can view any teacher's schedule
        if ($user->role_id === 1) {
            return true;
        }

        // Teachers can only view their own schedule
        if ($user->role_id === 2) {
            return $user->teacher && $user->teacher->id === $teacherId;
        }

        return false;
    }

    /**
     * Determine if the user can create timetable entries.
     * Only administrators can create timetable entries.
     *
     * @param User $user
     * @return bool
     */
    public function create(User $user): bool
    {
        return $user->role_id === 1;
    }

    /**
     * Determine if the user can delete timetable entries.
     * Only administrators can delete timetable entries.
     *
     * @param User $user
     * @param Timetable $timetable
     * @return bool
     */
    public function delete(User $user, Timetable $timetable): bool
    {
        return $user->role_id === 1;
    }
}