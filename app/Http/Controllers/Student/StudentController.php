<?php

namespace App\Http\Controllers\Student;

use App\Models\Student;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Services\Student\StudentService;
use App\Http\Resources\Student\StudentResource;
use App\Http\Requests\Student\StudentStoreRequest;
use App\Http\Requests\Student\StudentUpdateRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

/**
 * Student Controller
 * 
 * Handles all student management operations including:
 * - Listing students with filtering and pagination
 * - Creating, updating, and deleting students
 * - Viewing student details with role-based access
 * - Loading related data (user, parent, class, documents)
 * 
 * @package App\Http\Controllers\Student
 */
class StudentController extends Controller
{
    use AuthorizesRequests;
    
    /**
     * StudentController constructor.
     * 
     * @param StudentService $service
     */
    public function __construct(private StudentService $service) {}

    /**
     * Get a paginated list of students
     * 
     * @param Request $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Student::class);
        
        return $this->service->list($request->all());
    }

    /**
     * Create a new student
     * 
     * @param StudentStoreRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StudentStoreRequest $request)
    {
        $this->authorize('create', Student::class);
        
        return $this->service->create($request->all());
    }

    /**
     * Get details of a specific student with role-based access
     * 
     * Access control:
     * - Admin/Teacher: Can view any student
     * - Parent: Can only view their own children
     * - Student: Can only view their own profile
     * 
     * @param int $id
     * @return StudentResource
     */
    public function show($id)
    {
        $user = Auth::user();

        if (in_array($user->role_id, [1, 2])) {
            $student = Student::findOrFail($id);
        } elseif ($user->role_id == 3) {
            $student = Student::where('id', $id)
                ->whereHas('parentModel', function($q) use ($user) {
                    $q->where('user_id', $user->id);
                })
                ->firstOrFail();
        } elseif ($user->role_id == 4) {
            $student = Student::where('id', $id)
                ->where('user_id', $user->id)
                ->firstOrFail();
        } else {
            abort(403);
        }

        return new StudentResource($student->load(['user', 'parentModel.user', 'schoolClass', 'documents']));
    }

    /**
     * Update an existing student
     * 
     * @param StudentUpdateRequest $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(StudentUpdateRequest $request, $id)
    {
        $student = Student::findOrFail($id);
        $this->authorize('update', $student);
        
        return $this->service->update($student, $request->all());
    }

    /**
     * Delete a student
     * 
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $this->authorize('delete', $student);
        $this->service->delete($student);
        
        return response()->noContent();
    }
}