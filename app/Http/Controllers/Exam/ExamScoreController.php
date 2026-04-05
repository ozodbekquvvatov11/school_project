<?php

namespace App\Http\Controllers\Exam;

use App\Models\ExamScore;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Services\Exam\ExamScoreService;
use App\Http\Resources\Exam\ExamScoreResource;
use App\Http\Requests\Exam\ExamScoreStoreRequest;
use App\Http\Requests\Exam\ExamScoreBulkUploadRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ExamScoreController extends Controller
{
    use AuthorizesRequests;

    public function __construct(private ExamScoreService $service) {}

    /**
     * List exam scores - automatically filtered by role
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', ExamScore::class);
        
        $scores = $this->service->list($request->all(), $request->user());
        
        return ExamScoreResource::collection($scores);
    }

    /**
     * Get current student's scores (for student role)
     */
    public function myScores(Request $request): JsonResponse
    {
        $user = $request->user();
        
        if ($user->role_id !== 4) {
            return response()->json(['message' => 'Only students can access this endpoint'], 403);
        }
        
        $this->authorize('viewAny', ExamScore::class);
        
        $scores = $this->service->list([], $user);
        
        return response()->json([
            'data' => ExamScoreResource::collection($scores)
        ]);
    }

    /**
     * Get parent's children scores (for parent role)
     */
    public function parentChildScores(Request $request): JsonResponse
    {
        $user = $request->user();
        
        if ($user->role_id !== 3) {
            return response()->json(['message' => 'Only parents can access this endpoint'], 403);
        }
        
        $this->authorize('viewAny', ExamScore::class);
        
        $scores = $this->service->list([], $user);
        
        return response()->json([
            'data' => ExamScoreResource::collection($scores)
        ]);
    }

    /**
     * Store a single exam score
     */
    public function store(ExamScoreStoreRequest $request): JsonResponse
    {
        $this->authorize('create', ExamScore::class);

        $score = $this->service->submitScore($request->validated(), $request->user()->id);
        
        return response()->json([
            'message' => 'Score recorded successfully',
            'data' => new ExamScoreResource($score->load('exam', 'student'))
        ], 201);
    }

    /**
     * Bulk upload exam scores
     */
    public function bulkUpload(ExamScoreBulkUploadRequest $request, int $examId): JsonResponse
    {
        $this->authorize('create', ExamScore::class);

        $result = $this->service->bulkUpload($examId, $request->validated()['scores'], $request->user()->id);

        return response()->json([
            'message' => 'Bulk scores uploaded successfully',
            'data' => $result
        ]);
    }

    /**
     * Update an exam score
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $examScore = ExamScore::findOrFail($id);
        
        $this->authorize('update', $examScore);
        
        $validated = $request->validate([
            'score' => 'required|numeric|min:0',
            'teacher_remarks' => 'nullable|string'
        ]);
        
        $examScore->update([
            'score' => $validated['score'],
            'teacher_remarks' => $validated['teacher_remarks'] ?? null,
        ]);
        
        return response()->json([
            'message' => 'Score updated successfully',
            'data' => new ExamScoreResource($examScore->load('exam', 'student'))
        ]);
    }

    /**
     * Delete an exam score
     */
    public function destroy(ExamScore $examScore): JsonResponse
    {
        $this->authorize('delete', $examScore);
        
        $examScore->delete();
        
        return response()->json(['message' => 'Score removed successfully']);
    }

  
    
}