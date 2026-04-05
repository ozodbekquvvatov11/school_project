<?php

namespace App\Http\Controllers\Academic;

use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Services\Academic\SchoolClassService;
use App\Http\Resources\Academic\SchoolClassResource;
use App\Http\Requests\Academic\SchoolClassStoreRequest;
use App\Http\Requests\Academic\SchoolClassUpdateRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

/**
 * School Class Controller
 * 
 * Handles all class management operations including:
 * - Listing classes with filtering and pagination
 * - Creating, updating, and deleting classes
 * - Viewing class details with related sections
 * 
 * @package App\Http\Controllers\Academic
 */
class SchoolClassController extends Controller
{
    use AuthorizesRequests;

    /**
     * SchoolClassController constructor.
     * 
     * @param SchoolClassService $service
     */
    public function __construct(protected SchoolClassService $service) {}

    /**
     * Get a paginated list of classes
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', SchoolClass::class);
        
        $classes = $this->service->list($request->all());
        
        return SchoolClassResource::collection($classes)->response();
    }

    /**
     * Create a new class
     * 
     * @param SchoolClassStoreRequest $request
     * @return JsonResponse
     */
    public function store(SchoolClassStoreRequest $request): JsonResponse
    {
        $this->authorize('create', SchoolClass::class);
        
        $class = $this->service->create($request->validated());
        
        return (new SchoolClassResource($class))->response()->setStatusCode(201);
    }

    /**
     * Get details of a specific class
     * 
     * Loads related academic year and sections for complete class information.
     * 
     * @param SchoolClass $schoolClass
     * @return JsonResponse
     */
    public function show(SchoolClass $schoolClass): JsonResponse
    {
        $this->authorize('view', $schoolClass);
        
        $schoolClass->load(['academicYear', 'sections']);
        
        return (new SchoolClassResource($schoolClass))->toResponse(request());
    }

    /**
     * Update an existing class
     * 
     * @param SchoolClassUpdateRequest $request
     * @param SchoolClass $schoolClass
     * @return JsonResponse
     */
    public function update(SchoolClassUpdateRequest $request, SchoolClass $schoolClass): JsonResponse
    {
        $this->authorize('update', $schoolClass);
        
        $class = $this->service->update($schoolClass, $request->validated());
        
        return (new SchoolClassResource($class))->toResponse(request());
    }

    /**
     * Delete a class
     * 
     * @param SchoolClass $schoolClass
     * @return JsonResponse
     */
    public function destroy(SchoolClass $schoolClass): JsonResponse
    {
        $this->authorize('delete', $schoolClass);
        
        $this->service->delete($schoolClass);
        
        return response()->json(['message' => 'Class deleted successfully']);
    }
}