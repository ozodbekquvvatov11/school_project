<?php

namespace App\Http\Controllers\Exam;

use App\Http\Controllers\Controller;
use App\Http\Requests\Exam\GradingSchemeStoreRequest;
use App\Http\Requests\Exam\GradingSchemeUpdateRequest;
use App\Models\GradingScheme;
use App\Services\Exam\GradingSchemeService;
use App\Http\Resources\Exam\GradingSchemeResource;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Grading Scheme Controller
 * 
 * Handles all grading scheme operations including:
 * - Listing grading schemes with filtering
 * - Creating, updating, and deleting grading schemes
 * - Viewing grading scheme details with ranges
 * 
 * @package App\Http\Controllers\Exam
 */
class GradingSchemeController extends Controller
{
    use AuthorizesRequests;

    /**
     * GradingSchemeController constructor.
     * 
     * @param GradingSchemeService $service
     */
    public function __construct(private GradingSchemeService $service) {}

    /**
     * Get a list of grading schemes
     * 
     * @param Request $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', GradingScheme::class);
        
        $schemes = $this->service->list($request->all());
        
        return GradingSchemeResource::collection($schemes);
    }

    /**
     * Create a new grading scheme
     * 
     * @param GradingSchemeStoreRequest $request
     * @return JsonResponse
     */
    public function store(GradingSchemeStoreRequest $request)
    {
        $this->authorize('create', GradingScheme::class);
        
        $data = $request->validated();
        $data['is_active'] = $data['is_active'] ?? true;

        $scheme = GradingScheme::forceCreate($data);
        $scheme->refresh();

        return response()->json([
            'data' => [
                'id' => $scheme->id,
                'name' => $scheme->name,
                'is_active' => (bool) $scheme->is_active,
            ]
        ], 201);
    }

    /**
     * Get details of a specific grading scheme
     * 
     * @param GradingScheme $gradingScheme
     * @return GradingSchemeResource
     */
    public function show(GradingScheme $gradingScheme)
    {
        $this->authorize('view', $gradingScheme);
        
        $gradingScheme->load('ranges');
        
        return new GradingSchemeResource($gradingScheme);
    }

    /**
     * Update an existing grading scheme
     * 
     * @param GradingSchemeUpdateRequest $request
     * @param GradingScheme $gradingScheme
     * @return GradingSchemeResource
     */
    public function update(GradingSchemeUpdateRequest $request, GradingScheme $gradingScheme)
    {
        $this->authorize('update', $gradingScheme);
        
        $gradingScheme->forceFill($request->validated())->save();
        
        return new GradingSchemeResource($gradingScheme);
    }

    /**
     * Delete a grading scheme
     * 
     * @param GradingScheme $gradingScheme
     * @return JsonResponse
     */
    public function destroy(GradingScheme $gradingScheme): JsonResponse
    {
        $this->authorize('delete', $gradingScheme);
        
        $this->service->delete($gradingScheme);
        
        return response()->json(['message' => 'Grading scheme deleted successfully']);
    }
}