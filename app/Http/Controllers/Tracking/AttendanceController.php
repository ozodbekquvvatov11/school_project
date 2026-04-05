<?php

namespace App\Http\Controllers\Tracking;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Services\Tracking\AttendanceService;
use App\Http\Resources\Tracking\AttendanceResource;
use App\Http\Requests\Tracking\AttendanceStoreRequest;
use App\Http\Requests\Tracking\AttendanceUpdateRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

/**
 * Attendance Controller
 * 
 * Handles all attendance tracking operations including:
 * - Listing attendance records with filtering
 * - Creating attendance records
 * - Viewing attendance details
 * - Updating attendance records
 * 
 * @package App\Http\Controllers\Tracking
 */
class AttendanceController extends Controller
{
    use AuthorizesRequests;

    /**
     * AttendanceController constructor.
     * 
     * @param AttendanceService $service
     */
    public function __construct(protected AttendanceService $service) {}

    /**
     * Get a list of attendance records
     * 
     * @param Request $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Attendance::class);
        
        $attendances = $this->service->list($request->all());
        
        return AttendanceResource::collection($attendances);
    }

    /**
     * Create a new attendance record
     * 
     * @param AttendanceStoreRequest $request
     * @return AttendanceResource
     */
    public function store(AttendanceStoreRequest $request)
    {
        $this->authorize('create', Attendance::class);
        
        $attendance = $this->service->create($request->validated());
        
        return new AttendanceResource($attendance);
    }

    /**
     * Get details of a specific attendance record
     * 
     * @param Attendance $attendance
     * @return AttendanceResource
     */
    public function show(Attendance $attendance)
    {
        $this->authorize('view', $attendance);
        
        return new AttendanceResource($attendance->load('student.user'));
    }

    /**
     * Update an existing attendance record
     * 
     * @param AttendanceUpdateRequest $request
     * @param Attendance $attendance
     * @return AttendanceResource
     */
    public function update(AttendanceUpdateRequest $request, Attendance $attendance)
    {
        $this->authorize('update', $attendance);
        
        $updatedAttendance = $this->service->update($attendance, $request->validated());
        
        return new AttendanceResource($updatedAttendance);
    }
}