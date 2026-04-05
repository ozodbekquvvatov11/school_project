<?php

namespace App\Http\Controllers\Staff;

use App\Models\Role;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\Staff\RoleResource;

/**
 * Role Controller
 * 
 * Handles role management operations including:
 * - Listing all available roles
 * - Viewing role details
 * 
 * @package App\Http\Controllers\Staff
 */
class RoleController extends Controller
{
    /**
     * Get a list of all roles
     * 
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index()
    {
        return RoleResource::collection(Role::all());
    }

    /**
     * Get details of a specific role
     * 
     * @param Role $role
     * @return RoleResource
     */
    public function show(Role $role)
    {
        return new RoleResource($role);
    }
}