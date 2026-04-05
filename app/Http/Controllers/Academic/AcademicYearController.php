<?php

namespace App\Http\Controllers\Academic;

use App\Models\AcademicYear;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Services\Academic\AcademicYearService;
use App\Http\Resources\Academic\AcademicYearResource;
use App\Http\Requests\Academic\AcademicYearStoreRequest;
use App\Http\Requests\Academic\AcademicYearUpdateRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Http\Controllers\Controller;

/**
 * Academic Year Controller
 * 
 * Handles all academic year management operations including:
 * - Listing academic years with pagination
 * - Retrieving the current academic year
 * - Creating, updating, and deleting academic years
 * 
 * @package App\Http\Controllers\Academic
 */
class AcademicYearController extends Controller
{
    use AuthorizesRequests;

    /**
     * AcademicYearController constructor.
     * 
     * @param AcademicYearService $service
     */
    public function __construct(private AcademicYearService $service) {}

    /**
     * Get a paginated list of all academic years
     * 
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index()
    {
        $years = $this->service->list();
        return AcademicYearResource::collection($years);
    }

    /**
     * Get the current active academic year
     * 
     * Prioritizes the year marked as 'is_current'. 
     * Falls back to the most recent active year if no current year is set.
     * 
     * @return AcademicYearResource|JsonResponse
     */
    public function current()
    {
        $year = AcademicYear::where('is_current', true)->first();

        if (!$year) {
            $year = AcademicYear::where('is_active', true)
                ->orderBy('start_date', 'desc')
                ->first();
        }

        if (!$year) {
            return response()->json([
                'message' => 'No active academic year found'
            ], 404);
        }

        return new AcademicYearResource($year);
    }

    /**
     * Create a new academic year
     * 
     * @param AcademicYearStoreRequest $request
     * @return JsonResponse
     */
    public function store(AcademicYearStoreRequest $request): JsonResponse
    {
        $year = $this->service->create($request->validated());
        return response()->json(new AcademicYearResource($year), 201);
    }

    /**
     * Get details of a specific academic year
     * 
     * @param AcademicYear $academicYear
     * @return JsonResponse
     */
    public function show(AcademicYear $academicYear): JsonResponse
    {
        return response()->json(new AcademicYearResource($academicYear));
    }

    /**
     * Update an existing academic year
     * 
     * @param AcademicYearUpdateRequest $request
     * @param AcademicYear $academicYear
     * @return JsonResponse
     */
    public function update(AcademicYearUpdateRequest $request, AcademicYear $academicYear): JsonResponse
    {
        $year = $this->service->update($academicYear, $request->validated());
        return response()->json(new AcademicYearResource($year));
    }

    /**
     * Delete an academic year
     * 
     * Prevents deletion of the current academic year.
     * 
     * @param AcademicYear $academicYear
     * @return JsonResponse
     */
    public function destroy(AcademicYear $academicYear): JsonResponse
    {
        $this->authorize('delete', $academicYear);
        
        if ($academicYear->is_current) {
            return response()->json([
                'message' => 'Cannot delete the current academic year'
            ], 422);
        }

        $academicYear->delete();
        
        return response()->json([
            'message' => 'Academic year deleted successfully'
        ]);
    }
}