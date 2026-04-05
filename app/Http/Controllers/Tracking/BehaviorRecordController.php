<?php

namespace App\Http\Controllers\Tracking;

use App\Models\BehaviorRecord;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Tracking\BehaviorRecordService;
use App\Http\Resources\Tracking\BehaviorRecordResource;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Http\Requests\Tracking\BehaviorRecordStoreRequest;
use App\Http\Requests\Tracking\BehaviorRecordUpdateRequest;

/**
 * Behavior Record Controller
 * 
 * Handles all behavior record operations including:
 * - Listing behavior records with filtering
 * - Creating behavior records
 * - Viewing behavior record details with related data
 * - Updating behavior records
 * - Deleting behavior records
 * 
 * @package App\Http\Controllers\Tracking
 */
class BehaviorRecordController extends Controller
{
    use AuthorizesRequests;

    /**
     * BehaviorRecordController constructor.
     * 
     * @param BehaviorRecordService $service
     */
    public function __construct(protected BehaviorRecordService $service) {}

    /**
     * Get a list of behavior records
     * 
     * @param Request $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', BehaviorRecord::class);
        
        return BehaviorRecordResource::collection($this->service->list($request->all()));
    }

    /**
     * Create a new behavior record
     * 
     * @param BehaviorRecordStoreRequest $request
     * @return BehaviorRecordResource
     */
    public function store(BehaviorRecordStoreRequest $request)
    {
        $this->authorize('create', BehaviorRecord::class);
        
        $record = $this->service->create($request->validated());
        
        return new BehaviorRecordResource($record);
    }

    /**
     * Get details of a specific behavior record
     * 
     * @param BehaviorRecord $behavior
     * @return BehaviorRecordResource
     */
    public function show(BehaviorRecord $behavior)
    {
        $this->authorize('view', $behavior);
        
        return new BehaviorRecordResource($behavior->load(['student.user', 'staff']));
    }

    /**
     * Update an existing behavior record
     * 
     * @param BehaviorRecordUpdateRequest $request
     * @param BehaviorRecord $behavior
     * @return BehaviorRecordResource
     */
    public function update(BehaviorRecordUpdateRequest $request, BehaviorRecord $behavior)
    {
        $this->authorize('update', $behavior);
        
        $updated = $this->service->update($behavior, $request->validated());
        
        return new BehaviorRecordResource($updated);
    }

    /**
     * Delete a behavior record
     * 
     * @param BehaviorRecord $behavior
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(BehaviorRecord $behavior)
    {
        $this->authorize('delete', $behavior);
        
        $this->service->delete($behavior);
        
        return response()->noContent();
    }
}