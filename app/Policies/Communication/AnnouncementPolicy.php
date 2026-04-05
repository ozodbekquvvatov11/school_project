<?php

namespace App\Policies\Communication;

use App\Models\Announcement;
use App\Models\User;

/**
 * Announcement Policy
 * 
 * Defines authorization rules for announcement operations.
 * Administrators have full access; teachers can manage their own announcements.
 * 
 * @package App\Policies\Communication
 */
class AnnouncementPolicy
{
    /**
     * Determine if the user has super admin privileges.
     * Administrators can perform any announcement-related action.
     *
     * @param User $user
     * @return bool|null
     */
    public function before(User $user)
    {
        if ($user->role_id == 1) {
            return true;
        }

        return null;
    }

    /**
     * Determine if the user can view any announcements.
     *
     * @param User $user
     * @return bool
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine if the user can create announcements.
     * Administrators and teachers can create announcements.
     *
     * @param User $user
     * @return bool
     */
    public function create(User $user): bool
    {
        return in_array($user->role_id, [1, 2]);
    }

    /**
     * Determine if the user can update an announcement.
     * Teachers can only update their own announcements.
     *
     * @param User $user
     * @param Announcement $announcement
     * @return bool
     */
    public function update(User $user, Announcement $announcement): bool
    {
        return $user->role_id == 2 && $user->id == $announcement->user_id;
    }

    /**
     * Determine if the user can delete an announcement.
     * Teachers can only delete their own announcements.
     *
     * @param User $user
     * @param Announcement $announcement
     * @return bool
     */
    public function delete(User $user, Announcement $announcement): bool
    {
        return $user->role_id == 2 && $user->id == $announcement->user_id;
    }
}