<?php

namespace App\Http\Controllers\Academic;

use App\Models\Timetable;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Services\Academic\TimetableService;
use App\Services\Academic\AcademicYearService;
use App\Http\Resources\Academic\TimetableResource;
use App\Http\Requests\Academic\TimetableStoreRequest;

/**
 * Timetable Controller
 * 
 * Handles all timetable-related operations including:
 * - Retrieving personal schedules based on user roles
 * - Viewing section and teacher schedules
 * - Creating and deleting timetable entries
 * 
 * @package App\Http\Controllers\Academic
 */
class TimetableController extends Controller
{
    /**
     * TimetableController constructor.
     * 
     * @param TimetableService $service
     * @param AcademicYearService $yearService
     */
    public function __construct(
        private TimetableService $service,
        private AcademicYearService $yearService
    ) {}

    /**
     * Get personal timetable for the authenticated user
     * 
     * Automatically determines user role and returns the appropriate schedule:
     * - Admin: Empty collection (use section search endpoint)
     * - Teacher: Classes they teach
     * - Parent: Schedules of all their children
     * - Student: Their own section schedule
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function getMyTimetable(Request $request): JsonResponse
    {
        $user = $request->user();
        $schedule = $this->service->getMyTimetable($user);
        
        return TimetableResource::collection($schedule)->response();
    }

    /**
     * Get timetable for a specific section
     * 
     * @param Request $request
     * @param int $sectionId
     * @return JsonResponse
     */
    public function sectionView(Request $request, $sectionId): JsonResponse
    {
        $yearId = $request->get('academic_year_id');
        
        if (!$yearId) {
            $currentYear = $this->yearService->getCurrentYear();
            if (!$currentYear) {
                return response()->json(['message' => 'No active academic year found'], 404);
            }
            $yearId = $currentYear->id;
        }

        $schedule = $this->service->getSectionSchedule((int)$sectionId, (int)$yearId);
        
        return TimetableResource::collection($schedule)->response();
    }

    /**
     * Get timetable for a specific teacher
     * 
     * @param Request $request
     * @param int $teacherId
     * @return JsonResponse
     */
    public function teacherView(Request $request, $teacherId): JsonResponse
    {
        $yearId = $request->get('academic_year_id');
        
        if (!$yearId) {
            $currentYear = $this->yearService->getCurrentYear();
            if (!$currentYear) {
                return response()->json(['message' => 'No active academic year found'], 404);
            }
            $yearId = $currentYear->id;
        }

        $schedule = $this->service->getTeacherSchedule((int)$teacherId, (int)$yearId);
        
        return TimetableResource::collection($schedule)->response();
    }

    /**
     * Create a new timetable entry
     * 
     * @param TimetableStoreRequest $request
     * @return JsonResponse
     */
    public function store(TimetableStoreRequest $request): JsonResponse
    {
        $data = $request->validated();
        
        if (!isset($data['academic_year_id'])) {
            $currentYear = $this->yearService->getCurrentYear();
            if (!$currentYear) {
                return response()->json(['message' => 'No active academic year found'], 422);
            }
            $data['academic_year_id'] = $currentYear->id;
        }

        $data['room_number'] = $request->input('room_number');
        $timetable = $this->service->create($data);
        
        return response()->json(new TimetableResource($timetable), 201);
    }

    /**
     * Delete a timetable entry
     * 
     * Only administrators can delete timetable entries.
     * 
     * @param Request $request
     * @param Timetable $timetable
     * @return JsonResponse
     */
    public function destroy(Request $request, Timetable $timetable): JsonResponse
    {
        if ((int)$request->user()->role_id !== 1) {
            return response()->json([
                'message' => 'Only administrators can delete timetable entries.'
            ], 403);
        }

        $this->service->delete($timetable);
        
        return response()->json(['message' => 'Timetable entry deleted successfully']);
    }
}