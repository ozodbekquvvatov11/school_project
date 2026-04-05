<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\Staff\TeacherStoreRequest;
use App\Http\Requests\Staff\TeacherUpdateRequest;
use App\Http\Resources\Staff\TeacherResource;
use App\Models\Teacher;
use App\Services\Staff\TeacherService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Teacher Controller
 * 
 * Handles all teacher management operations including:
 * - Listing teachers with filtering and pagination
 * - Creating, updating, and deleting teachers
 * - Viewing teacher details with user information
 * - Getting teacher's assigned classes and subjects
 * 
 * @package App\Http\Controllers\Staff
 */
class TeacherController extends Controller
{
    use AuthorizesRequests;

    /**
     * TeacherController constructor.
     * 
     * @param TeacherService $service
     */
    public function __construct(private TeacherService $service) {}

    /**
     * Get a paginated list of teachers
     * 
     * @param Request $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Teacher::class);
        
        return TeacherResource::collection($this->service->list($request->all()));
    }

    /**
     * Create a new teacher
     * 
     * @param TeacherStoreRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(TeacherStoreRequest $request)
    {
        $this->authorize('create', Teacher::class);
        
        $teacher = $this->service->create($request->validated());
        
        return response()->json(new TeacherResource($teacher), 201);
    }

    /**
     * Get details of a specific teacher
     * 
     * @param Teacher $teacher
     * @return TeacherResource
     */
    public function show(Teacher $teacher)
    {
        $this->authorize('view', $teacher);
        
        return new TeacherResource($teacher->load('user'));
    }

    /**
     * Update an existing teacher
     * 
     * @param TeacherUpdateRequest $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(TeacherUpdateRequest $request, $id)
    {
        $teacher = Teacher::findOrFail($id);
        $updatedTeacher = $this->service->update($teacher, $request->validated());
        
        return response()->json([
            'message' => 'Teacher updated successfully',
            'data' => new TeacherResource($updatedTeacher)
        ]);
    }

    /**
     * Get classes assigned to the authenticated teacher
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function getMyAssignedClasses()
    {
        $user = Auth::user();
        $teacher = Teacher::where('user_id', $user->id)->first();

        if (!$teacher) {
            return response()->json(['class_ids' => []]);
        }

        $classIds = $this->service->getMyAssignedClasses($teacher->id);

        return response()->json(['class_ids' => $classIds]);
    }

    /**
     * Get subjects assigned to the authenticated teacher for a specific class
     * 
     * @param int $classId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getMySubjectsForClass($classId)
    {
        $user = Auth::user();
        $teacher = Teacher::where('user_id', $user->id)->first();

        if (!$teacher) {
            return response()->json(['subjects' => []]);
        }

        $subjects = $this->service->getAssignedSubjectsForClass($teacher->id, $classId);

        return response()->json(['subjects' => $subjects]);
    }

    /**
     * Delete a teacher
     * 
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $teacher = Teacher::findOrFail($id);
        $this->authorize('delete', $teacher);
        $this->service->delete($teacher);

        return response()->noContent();
    }
}