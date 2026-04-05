<?php

namespace App\Policies\Setting;

use App\Models\User;
use App\Models\Setting;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Setting Policy
 * 
 * Defines authorization rules for system settings operations.
 * Only administrators can view and update settings.
 * 
 * @package App\Policies\Setting
 */
class SettingPolicy
{
    use HandlesAuthorization;

    /**
     * Determine if the user can view any settings.
     * Only administrators can view system settings.
     *
     * @param User $user
     * @return bool
     */
    public function viewAny(User $user): bool
    {
        return $user->role_id === 1;
    }

    /**
     * Determine if the user can update settings.
     * Only administrators can update system settings.
     *
     * @param User $user
     * @return bool
     */
    public function update(User $user): bool
    {
        return $user->role_id === 1;
    }
}