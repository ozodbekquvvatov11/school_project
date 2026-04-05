<?php

namespace App\Services\Staff;

use App\Models\Role;

/**
 * Role Service
 * 
 * Handles business logic for role operations including:
 * - Listing roles with user counts
 * - Creating, updating, and deleting roles
 * - Protecting system roles from deletion
 * 
 * @package App\Services\Staff
 */
class RoleService
{
    /**
     * Get a list of all roles with user counts.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function list()
    {
        return Role::withCount('users')->orderBy('id')->get();
    }

    /**
     * Create a new role.
     *
     * @param array $data
     * @return Role
     */
    public function create(array $data): Role
    {
        return Role::create($data);
    }

    /**
     * Update an existing role.
     *
     * @param Role $role
     * @param array $data
     * @return Role
     */
    public function update(Role $role, array $data): Role
    {
        $role->update($data);

        return $role;
    }

    /**
     * Delete a role.
     * Prevents deletion of core system roles (Admin, Teacher, Parent, Student).
     *
     * @param Role $role
     * @return void
     */
    public function delete(Role $role): void
    {
        if ($role->id <= 4) {
            abort(403, 'Cannot delete system roles.');
        }

        $role->delete();
    }
}