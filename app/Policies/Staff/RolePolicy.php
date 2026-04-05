<?php

namespace App\Policies\Staff;

use App\Models\User;
use App\Models\Role;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Role Policy
 * 
 * Defines authorization rules for role operations.
 * All authenticated users can view roles; only administrators can create,
 * update, or delete roles.
 * 
 * @package App\Policies\Staff
 */
class RolePolicy
{
    use HandlesAuthorization;

    /**
     * Determine if the user can view any roles.
     * All authenticated users need to see roles for dropdowns and selections.
     *
     * @param User $user
     * @return bool
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine if the user can view a specific role.
     * All authenticated users can view role details.
     *
     * @param User $user
     * @param Role $role
     * @return bool
     */
    public function view(User $user, Role $role): bool
    {
        return true;
    }

    /**
     * Determine if the user can create roles.
     * Only administrators can create roles.
     *
     * @param User $user
     * @return bool
     */
    public function create(User $user): bool
    {
        return $user->role_id === 1;
    }

    /**
     * Determine if the user can update a role.
     * Only administrators can update roles.
     *
     * @param User $user
     * @param Role $role
     * @return bool
     */
    public function update(User $user, Role $role): bool
    {
        return $user->role_id === 1;
    }

    /**
     * Determine if the user can delete a role.
     * Only administrators can delete roles.
     *
     * @param User $user
     * @param Role $role
     * @return bool
     */
    public function delete(User $user, Role $role): bool
    {
        return $user->role_id === 1;
    }
}