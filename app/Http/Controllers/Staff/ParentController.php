<?php

namespace App\Http\Controllers\Staff;

use App\Models\ParentModel;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Staff\ParentService;

/**
 * Parent Controller
 * 
 * Handles all parent management operations including:
 * - Listing parents with pagination
 * - Creating, updating, and deleting parents
 * - Managing parent-student relationships
 * 
 * @package App\Http\Controllers\Staff
 */
class ParentController extends Controller
{
    /**
     * ParentController constructor.
     * 
     * @param ParentService $service
     */
    public function __construct(private ParentService $service) {}

    /**
     * Get a paginated list of parents
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        return response()->json($this->service->list($request->all()));
    }

    /**
     * Create a new parent
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $parent = $this->service->create($request->all());
        
        return response()->json($parent, 201);
    }

    /**
     * Update an existing parent
     * 
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        $parent = ParentModel::findOrFail($id);
        $updated = $this->service->update($parent, $request->all());
        
        return response()->json($updated);
    }

    /**
     * Delete a parent
     * 
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $parent = ParentModel::findOrFail($id);
        $this->service->delete($parent);
        
        return response()->noContent();
    }
}