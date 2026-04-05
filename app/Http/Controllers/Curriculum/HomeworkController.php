<?php

namespace App\Http\Controllers\Curriculum;

use App\Models\Homework;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Services\Curriculum\HomeworkService;
use App\Http\Resources\Curriculum\HomeworkResource;
use App\Http\Requests\Curriculum\HomeworkStoreRequest;
use App\Http\Requests\Curriculum\HomeworkUpdateRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

/**
 * Homework Controller
 * 
 * Handles all homework operations including:
 * - Listing homework with filtering
 * - Creating, updating, and deleting homework assignments
 * - Viewing homework details with related data
 * 
 * @package App\Http\Controllers\Curriculum
 */
class HomeworkController extends Controller
{
    use AuthorizesRequests;

    /**
     * HomeworkController constructor.
     * 
     * @param HomeworkService $service
     */
    public function __construct(private HomeworkService $service) {}

    /**
     * Get a list of homework assignments
     * 
     * @param Request $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index(Request $request)
    {
        $homeworks = $this->service->list($request->all());
        
        return HomeworkResource::collection($homeworks)->additional([
            'user_role' => $request->user() ? (int)$request->user()->role_id : 4
        ]);
    }

    /**
     * Create a new homework assignment
     * 
     * @param HomeworkStoreRequest $request
     * @return HomeworkResource
     */
    public function store(HomeworkStoreRequest $request)
    {
        $this->authorize('create', Homework::class);

        $data = $request->validated();
        $homework = $this->service->create($data, $request->file('file'));
        
        return new HomeworkResource($homework->load(['subject', 'schoolClass']));
    }

    /**
     * Get details of a specific homework assignment
     * 
     * @param Homework $homework
     * @return HomeworkResource
     */
    public function show(Homework $homework)
    {
        $this->authorize('view', $homework);

        $homework->load(['subject', 'schoolClass', 'section', 'teacher.user']);
        
        return new HomeworkResource($homework);
    }

    /**
     * Update an existing homework assignment
     * 
     * @param HomeworkUpdateRequest $request
     * @param Homework $homework
     * @return HomeworkResource
     */
    public function update(HomeworkUpdateRequest $request, Homework $homework)
    {
        $this->authorize('update', $homework);

        $updated = $this->service->update(
            $homework,
            $request->validated(),
            $request->file('attachment')
        );
        
        return new HomeworkResource($updated->load(['subject', 'schoolClass', 'section', 'teacher.user']));
    }

    /**
     * Delete a homework assignment
     * 
     * @param Homework $homework
     * @return JsonResponse
     */
    public function destroy(Homework $homework): JsonResponse
    {
        $this->authorize('delete', $homework);

        $this->service->delete($homework);
        
        return response()->json(['message' => 'Homework deleted successfully']);
    }
}