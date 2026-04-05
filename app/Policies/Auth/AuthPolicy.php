<?php

namespace App\Policies\Auth;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Auth Policy
 * 
 * Defines authorization rules for authentication-related operations.
 * Administrators have full access; teachers have limited access.
 * 
 * @package App\Policies\Auth
 */
class AuthPolicy
{
    use HandlesAuthorization;

    /**
     * Determine if the user has super admin privileges.
     * Administrators can perform any authentication-related action.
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
     * Determine if the user can access the administrative dashboard.
     *
     * @param User $user
     * @return bool
     */
    public function accessAdminPanel(User $user): bool
    {
        return in_array($user->role_id, [1, 2]);
    }

    /**
     * Determine if the user can change a user's password.
     *
     * @param User $user
     * @param User $targetUser
     * @return bool
     */
    public function updatePassword(User $user, User $targetUser): bool
    {
        return $user->id === $targetUser->id;
    }

    /**
     * Determine if the user can manage roles and permissions.
     * Only administrators can manage roles.
     *
     * @param User $user
     * @return bool
     */
    public function manageRoles(User $user): bool
    {
        return $user->role_id === 1;
    }

    /**
     * Determine if the user can view authentication audit logs.
     * Only administrators can view audit logs.
     *
     * @param User $user
     * @return bool
     */
    public function viewAuditLogs(User $user): bool
    {
        return $user->role_id === 1;
    }
}