<?php

namespace App\Http\Controllers\Academic;

use App\Models\Section;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Academic\SectionService;
use App\Http\Resources\Academic\SectionResource;
use App\Http\Requests\Academic\SectionStoreRequest;
use App\Http\Requests\Academic\SectionUpdateRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

/**
 * Section Controller
 * 
 * Handles all section management operations including:
 * - Listing sections with filtering and pagination
 * - Creating, updating, and deleting sections
 * - Viewing section details with related school class and teacher
 * 
 * @package App\Http\Controllers\Academic
 */
class SectionController extends Controller
{
    use AuthorizesRequests;

    /**
     * @var SectionService
     */
    protected SectionService $service;

    /**
     * SectionController constructor.
     * 
     * @param SectionService $service
     */
    public function __construct(SectionService $service)
    {
        $this->service = $service;
    }

    /**
     * Get a paginated list of sections
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        $sections = $this->service->list($request->all());
        
        return response()->json([
            'data' => $sections->items()
        ]);
    }

    /**
     * Create a new section
     * 
     * @param SectionStoreRequest $request
     * @return SectionResource
     */
    public function store(SectionStoreRequest $request)
    {
        $this->authorize('create', Section::class);
        
        $section = $this->service->create($request->validated());
        
        return new SectionResource($section);
    }

    /**
     * Get details of a specific section
     * 
     * Loads related school class and teacher for complete section information.
     * 
     * @param Section $section
     * @return SectionResource
     */
    public function show(Section $section)
    {
        $this->authorize('view', $section);
        
        $section->load(['schoolClass', 'teacher']);
        
        return new SectionResource($section);
    }

    /**
     * Update an existing section
     * 
     * @param SectionUpdateRequest $request
     * @param Section $section
     * @return SectionResource
     */
    public function update(SectionUpdateRequest $request, Section $section)
    {
        $this->authorize('update', $section);
        
        $updated = $this->service->update($section, $request->validated());
        
        return new SectionResource($updated);
    }

    /**
     * Delete a section
     * 
     * @param Section $section
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Section $section)
    {
        $this->authorize('delete', $section);
        
        $this->service->delete($section);
        
        return response()->json(['message' => 'Section deleted successfully']);
    }
}