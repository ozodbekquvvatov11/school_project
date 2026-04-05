<?php

namespace App\Policies\Staff;

use App\Models\User;
use App\Models\ParentModel;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Parent Policy
 * 
 * Defines authorization rules for parent operations.
 * Administrators have full access; teachers can view parents;
 * parents can view their own profile.
 * 
 * @package App\Policies\Staff
 */
class ParentPolicy
{
    use HandlesAuthorization;

    /**
     * Determine if the user has super admin privileges.
     * Administrators are automatically granted all permissions.
     *
     * @param User $user
     * @return bool|null
     */
    public function before(User $user)
    {
        if ($user->role_id === 1) {
            return true;
        }

        return null;
    }

    /**
     * Determine if the user can view any parents.
     * Teachers can view parents.
     *
     * @param User $user
     * @return bool
     */
    public function viewAny(User $user): bool
    {
        return $user->role_id === 2;
    }

    /**
     * Determine if the user can view a specific parent.
     * Parents can view their own profile; teachers can view any parent.
     *
     * @param User $user
     * @param ParentModel $parent
     * @return bool
     */
    public function view(User $user, ParentModel $parent): bool
    {
        if ($user->id === $parent->user_id) {
            return true;
        }

        return $user->role_id === 2;
    }

    /**
     * Determine if the user can create parents.
     * Only administrators can create parents.
     *
     * @param User $user
     * @return bool
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine if the user can update a parent.
     * Only administrators can update parents.
     *
     * @param User $user
     * @param ParentModel $parent
     * @return bool
     */
    public function update(User $user, ParentModel $parent): bool
    {
        return false;
    }

    /**
     * Determine if the user can delete a parent.
     * Only administrators can delete parents.
     *
     * @param User $user
     * @param ParentModel $parent
     * @return bool
     */
    public function delete(User $user, ParentModel $parent): bool
    {
        return false;
    }
}