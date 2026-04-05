<?php

namespace App\Http\Controllers\Curriculum;

use App\Http\Controllers\Controller;
use App\Models\ClassSubjectTeacher;
use App\Services\Curriculum\ClassSubjectTeacherService;
use App\Http\Resources\Curriculum\ClassSubjectTeacherResource;
use App\Http\Requests\Curriculum\ClassSubjectTeacherStoreRequest;
use App\Http\Requests\Curriculum\ClassSubjectTeacherUpdateRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Class Subject Teacher Controller
 * 
 * Handles all class-subject-teacher allocation operations including:
 * - Listing assignments with filtering
 * - Creating, updating, and removing assignments
 * - Viewing assignment details with related data
 * 
 * @package App\Http\Controllers\Curriculum
 */
class ClassSubjectTeacherController extends Controller
{
    /**
     * ClassSubjectTeacherController constructor.
     * 
     * @param ClassSubjectTeacherService $service
     */
    public function __construct(private ClassSubjectTeacherService $service) {}

    /**
     * Get a list of class-subject-teacher assignments
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $assignments = $this->service->list($request->all());
        
        return ClassSubjectTeacherResource::collection($assignments)->response();
    }

    /**
     * Create a new class-subject-teacher assignment
     * 
     * @param ClassSubjectTeacherStoreRequest $request
     * @return JsonResponse
     */
    public function store(ClassSubjectTeacherStoreRequest $request): JsonResponse
    {
        $assignment = $this->service->assign($request->validated());
        
        return response()->json(
            new ClassSubjectTeacherResource($assignment->load(['schoolClass', 'section', 'subject', 'teacher.user'])),
            201
        );
    }

    /**
     * Get details of a specific assignment
     * 
     * @param int $id
     * @return ClassSubjectTeacherResource
     */
    public function show($id): ClassSubjectTeacherResource
    {
        $assignment = ClassSubjectTeacher::with(['schoolClass', 'section', 'subject', 'teacher.user'])
            ->findOrFail($id);
        
        return new ClassSubjectTeacherResource($assignment);
    }

    /**
     * Update an existing assignment
     * 
     * @param ClassSubjectTeacherUpdateRequest $request
     * @param int $id
     * @return ClassSubjectTeacherResource
     */
    public function update(ClassSubjectTeacherUpdateRequest $request, $id): ClassSubjectTeacherResource
    {
        $assignment = ClassSubjectTeacher::findOrFail($id);
        $updated = $this->service->update($assignment, $request->validated());
        
        return new ClassSubjectTeacherResource($updated->load(['schoolClass', 'section', 'subject', 'teacher.user']));
    }

    /**
     * Remove a class-subject-teacher assignment
     * 
     * Prevents removal if the assignment has existing grades.
     * 
     * @param int $id
     * @return JsonResponse
     */
    public function destroy($id): JsonResponse
    {
        $assignment = ClassSubjectTeacher::findOrFail($id);

        if (method_exists($assignment, 'grades') && $assignment->grades()->exists()) {
            return response()->json([
                'message' => 'Cannot remove assignment with existing grades'
            ], 422);
        }

        $this->service->remove($assignment);
        
        return response()->json(['message' => 'Assignment removed successfully']);
    }
}