<?php

namespace App\Http\Controllers\Exam;

use App\Http\Controllers\Controller;
use App\Http\Requests\Exam\ExamStoreRequest;
use App\Http\Requests\Exam\ExamUpdateRequest;
use App\Models\Exam;
use App\Services\Exam\ExamService;
use App\Http\Resources\Exam\ExamResource;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Exam Controller
 * 
 * Handles all exam management operations including:
 * - Listing exams with pagination
 * - Creating, updating, and deleting exams
 * - Viewing exam details with related data
 * 
 * @package App\Http\Controllers\Exam
 */
class ExamController extends Controller
{
    use AuthorizesRequests;

    /**
     * ExamController constructor.
     * 
     * @param ExamService $service
     */
    public function __construct(private ExamService $service) {}

    /**
     * Get a paginated list of exams
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request)
    {
        $exams = $this->service->list($request->all());
        
        return response()->json([
            'data' => ExamResource::collection($exams->items()),
            'meta' => [
                'current_page' => $exams->currentPage(),
                'last_page' => $exams->lastPage(),
                'per_page' => $exams->perPage(),
                'total' => $exams->total(),
            ],
            'user_role' => $request->user() ? (int)$request->user()->role_id : 4
        ]);
    }

    /**
     * Create a new exam
     * 
     * @param ExamStoreRequest $request
     * @return JsonResponse
     */
    public function store(ExamStoreRequest $request)
    {
        $this->authorize('create', Exam::class);
        
        $exam = $this->service->create($request->validated());
        
        return response()->json(new ExamResource($exam->load(['schoolClass', 'subject'])), 201);
    }

    /**
     * Get details of a specific exam
     * 
     * @param Exam $exam
     * @return ExamResource
     */
    public function show(Exam $exam)
    {
        $this->authorize('view', $exam);
        
        $exam->load(['schoolClass', 'subject', 'academicYear']);
        
        return new ExamResource($exam);
    }

    /**
     * Update an existing exam
     * 
     * @param ExamUpdateRequest $request
     * @param Exam $exam
     * @return ExamResource
     */
    public function update(ExamUpdateRequest $request, Exam $exam)
    {
        $this->authorize('update', $exam);
        
        $updated = $this->service->update($exam, $request->validated());
        
        return new ExamResource($updated);
    }

    /**
     * Delete an exam
     * 
     * @param Exam $exam
     * @return JsonResponse
     */
    public function destroy(Exam $exam): JsonResponse
    {
        $this->authorize('delete', $exam);
        
        $this->service->delete($exam);
        
        return response()->json(['message' => 'Exam deleted successfully']);
    }
}