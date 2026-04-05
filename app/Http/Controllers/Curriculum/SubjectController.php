<?php

namespace App\Http\Controllers\Curriculum;

use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Services\Curriculum\SubjectService;
use App\Http\Resources\Curriculum\SubjectResource;
use App\Http\Requests\Curriculum\SubjectStoreRequest;
use App\Http\Requests\Curriculum\SubjectUpdateRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

/**
 * Subject Controller
 * 
 * Handles all subject management operations including:
 * - Listing subjects with filtering
 * - Creating, updating, and deleting subjects
 * - Viewing subject details
 * 
 * @package App\Http\Controllers\Curriculum
 */
class SubjectController extends Controller
{
    use AuthorizesRequests;

    /**
     * SubjectController constructor.
     * 
     * @param SubjectService $service
     */
    public function __construct(private SubjectService $service) {}

    /**
     * Get a list of subjects
     * 
     * @param Request $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Subject::class);
        
        $subjects = $this->service->list($request->all());
        
        return SubjectResource::collection($subjects);
    }

    /**
     * Create a new subject
     * 
     * @param SubjectStoreRequest $request
     * @return SubjectResource
     */
    public function store(SubjectStoreRequest $request)
    {
        $this->authorize('create', Subject::class);
        
        $subject = $this->service->create($request->validated());
        
        return new SubjectResource($subject);
    }

    /**
     * Get details of a specific subject
     * 
     * @param Subject $subject
     * @return SubjectResource
     */
    public function show(Subject $subject)
    {
        $this->authorize('view', $subject);
        
        return new SubjectResource($subject);
    }

    /**
     * Update an existing subject
     * 
     * @param SubjectUpdateRequest $request
     * @param Subject $subject
     * @return SubjectResource
     */
    public function update(SubjectUpdateRequest $request, Subject $subject)
    {
        $this->authorize('update', $subject);
        
        $updated = $this->service->update($subject, $request->validated());
        
        return new SubjectResource($updated);
    }

    /**
     * Delete a subject
     * 
     * @param Subject $subject
     * @return JsonResponse
     */
    public function destroy(Subject $subject): JsonResponse
    {
        $this->authorize('delete', $subject);
        
        $this->service->delete($subject);
        
        return response()->json(['message' => 'Subject deleted successfully']);
    }
}