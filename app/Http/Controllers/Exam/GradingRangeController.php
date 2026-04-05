<?php

namespace App\Http\Controllers\Exam;

use App\Http\Controllers\Controller;
use App\Http\Requests\Exam\GradingRangeStoreRequest;
use App\Http\Requests\Exam\GradingRangeUpdateRequest;
use App\Models\GradingRange;
use App\Services\Exam\GradingRangeService;
use App\Http\Resources\Exam\GradingRangeResource;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Grading Range Controller
 * 
 * Handles all grading range operations including:
 * - Listing grading ranges with filtering
 * - Creating, updating, and deleting grading ranges
 * - Viewing grading range details
 * 
 * @package App\Http\Controllers\Exam
 */
class GradingRangeController extends Controller
{
    use AuthorizesRequests;

    /**
     * GradingRangeController constructor.
     * 
     * @param GradingRangeService $service
     */
    public function __construct(private GradingRangeService $service) {}

    /**
     * Get a list of grading ranges
     * 
     * @param Request $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', GradingRange::class);
        
        $ranges = $this->service->list($request->all());
        
        return GradingRangeResource::collection($ranges);
    }

    /**
     * Create a new grading range
     * 
     * @param GradingRangeStoreRequest $request
     * @return JsonResponse
     */
    public function store(GradingRangeStoreRequest $request)
    {
        $this->authorize('create', GradingRange::class);
        
        $range = $this->service->create($request->validated());
        
        return response()->json(new GradingRangeResource($range), 201);
    }

    /**
     * Get details of a specific grading range
     * 
     * @param GradingRange $gradingRange
     * @return GradingRangeResource
     */
    public function show(GradingRange $gradingRange)
    {
        $this->authorize('view', $gradingRange);
        
        return new GradingRangeResource($gradingRange);
    }

    /**
     * Update an existing grading range
     * 
     * @param GradingRangeUpdateRequest $request
     * @param GradingRange $gradingRange
     * @return GradingRangeResource
     */
    public function update(GradingRangeUpdateRequest $request, GradingRange $gradingRange)
    {
        $this->authorize('update', $gradingRange);
        
        $updated = $this->service->update($gradingRange, $request->validated());
        
        return new GradingRangeResource($updated);
    }

    /**
     * Delete a grading range
     * 
     * @param GradingRange $gradingRange
     * @return JsonResponse
     */
    public function destroy(GradingRange $gradingRange): JsonResponse
    {
        $this->authorize('delete', $gradingRange);
        
        $this->service->delete($gradingRange);
        
        return response()->json(['message' => 'Grading range deleted successfully']);
    }
}