<?php

namespace App\Http\Controllers\Student;

use Illuminate\Http\Request;
use App\Models\StudentDocument;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Services\Student\StudentDocumentService;
use App\Http\Resources\Student\StudentDocumentResource;
use App\Http\Requests\Student\StudentDocumentStoreRequest;

/**
 * Student Document Controller
 * 
 * Handles all student document operations including:
 * - Listing documents for a specific student
 * - Uploading documents
 * - Deleting documents
 * 
 * @package App\Http\Controllers\Student
 */
class StudentDocumentController extends Controller
{
    /**
     * StudentDocumentController constructor.
     * 
     * @param StudentDocumentService $service
     */
    public function __construct(private StudentDocumentService $service) {}

    /**
     * Get all documents for a specific student
     * 
     * @param Request $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index(Request $request)
    {
        $request->validate(['student_id' => 'required|integer']);
        
        $documents = $this->service->listByStudent($request->student_id);
        
        return StudentDocumentResource::collection($documents);
    }

    /**
     * Upload a new student document
     * 
     * @param StudentDocumentStoreRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StudentDocumentStoreRequest $request)
    {
        $document = $this->service->upload($request->validated(), $request->file('file'));
        
        return response()->json(new StudentDocumentResource($document), 201);
    }

    /**
     * Delete a student document
     * 
     * Only administrators can delete documents.
     * 
     * @param StudentDocument $document
     * @return JsonResponse
     */
    public function destroy(StudentDocument $document): JsonResponse
    {
        if (request()->user()->role_id !== 1) {
            abort(403, 'Only administrators can delete documents.');
        }

        $this->service->delete($document);
        
        return response()->json(['message' => 'Document deleted successfully']);
    }
}