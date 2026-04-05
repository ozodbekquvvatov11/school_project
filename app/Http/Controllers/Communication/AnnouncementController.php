<?php

namespace App\Http\Controllers\Communication;

use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Services\Communication\AnnouncementService;
use App\Http\Resources\Communication\AnnouncementResource;
use App\Http\Requests\Communication\AnnouncementStoreRequest;
use App\Http\Requests\Communication\AnnouncementUpdateRequest;

/**
 * Announcement Controller
 * 
 * Handles all announcement operations including:
 * - Listing announcements for users
 * - Creating, updating, and deleting announcements
 * - Viewing announcement details
 * 
 * @package App\Http\Controllers\Communication
 */
class AnnouncementController extends Controller
{
    /**
     * AnnouncementController constructor.
     * 
     * @param AnnouncementService $service
     */
    public function __construct(private AnnouncementService $service) {}

    /**
     * Get a list of announcements for the authenticated user
     * 
     * @param Request $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index(Request $request)
    {
        $announcements = $this->service->listForUser($request->user(), $request->all());
        
        return AnnouncementResource::collection($announcements);
    }

    /**
     * Create a new announcement
     * 
     * @param AnnouncementStoreRequest $request
     * @return AnnouncementResource
     */
    public function store(AnnouncementStoreRequest $request)
    {
        $announcement = $this->service->create($request->validated());
        
        return new AnnouncementResource($announcement->load('user'));
    }

    /**
     * Get details of a specific announcement
     * 
     * @param Announcement $announcement
     * @return AnnouncementResource
     */
    public function show(Announcement $announcement)
    {
        return new AnnouncementResource($announcement->load('user'));
    }

    /**
     * Update an existing announcement
     * 
     * @param AnnouncementUpdateRequest $request
     * @param Announcement $announcement
     * @return AnnouncementResource
     */
    public function update(AnnouncementUpdateRequest $request, Announcement $announcement)
    {
        if ($request->user()->cannot('update', $announcement)) {
            abort(403, 'Unauthorized');
        }

        $updated = $this->service->update($announcement, $request->validated());
        
        return new AnnouncementResource($updated);
    }

    /**
     * Delete an announcement
     * 
     * @param Request $request
     * @param Announcement $announcement
     * @return JsonResponse
     */
    public function destroy(Request $request, Announcement $announcement): JsonResponse
    {
        if ($request->user()->cannot('delete', $announcement)) {
            abort(403, 'Unauthorized');
        }

        $this->service->delete($announcement);
        
        return response()->json(['message' => 'Announcement deleted successfully']);
    }
}