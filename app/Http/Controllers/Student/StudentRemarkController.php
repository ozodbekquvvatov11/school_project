<?php

namespace App\Http\Controllers\Student;

use Illuminate\Http\Request;
use App\Models\StudentRemark;
use App\Http\Controllers\Controller;
use App\Services\Student\StudentRemarkService;
use App\Http\Resources\Student\StudentRemarkResource;
use App\Http\Requests\Student\StudentRemarkStoreRequest;

/**
 * Student Remark Controller
 * 
 * Handles all student remark operations including:
 * - Listing remarks for a specific student
 * - Creating remarks
 * - Deleting remarks with role-based authorization
 * 
 * @package App\Http\Controllers\Student
 */
class StudentRemarkController extends Controller
{
    /**
     * StudentRemarkController constructor.
     * 
     * @param StudentRemarkService $service
     */
    public function __construct(private StudentRemarkService $service) {}

    /**
     * Get all remarks for a specific student
     * 
     * @param Request $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index(Request $request)
    {
        $request->validate(['student_id' => 'required|integer']);
        
        $remarks = $this->service->listForStudent($request->student_id, $request->user());
        
        return StudentRemarkResource::collection($remarks);
    }

    /**
     * Create a new student remark
     * 
     * @param StudentRemarkStoreRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StudentRemarkStoreRequest $request)
    {
        $remark = $this->service->create($request->validated(), $request->user());
        
        return response()->json(new StudentRemarkResource($remark), 201);
    }

    /**
     * Delete a student remark
     * 
     * Authorization rules:
     * - Admin (role_id = 1) can delete any remark
     * - Teacher can only delete their own remarks
     * 
     * @param StudentRemark $remark
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(StudentRemark $remark)
    {
        $user = request()->user();
        $isAuthor = $user->role_id === 2 && $remark->teacher && $remark->teacher->user_id === $user->id;

        if ($user->role_id !== 1 && !$isAuthor) {
            abort(403, 'You do not have permission to delete this remark.');
        }

        $this->service->delete($remark);
        
        return response()->noContent();
    }
}