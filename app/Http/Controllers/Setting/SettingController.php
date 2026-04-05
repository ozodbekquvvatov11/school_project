<?php

namespace App\Http\Controllers\Setting;

use App\Http\Controllers\Controller;
use App\Http\Requests\Setting\SettingUpdateRequest;
use App\Services\Setting\SettingService;
use App\Models\Setting;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

/**
 * Setting Controller
 * 
 * Handles all system settings operations including:
 * - Listing all settings
 * - Batch updating settings
 * 
 * @package App\Http\Controllers\Setting
 */
class SettingController extends Controller
{
    use AuthorizesRequests;

    /**
     * SettingController constructor.
     * 
     * @param SettingService $service
     */
    public function __construct(private SettingService $service) {}

    /**
     * Get all system settings
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $this->authorize('viewAny', Setting::class);
        
        $settings = $this->service->list();
        
        return response()->json(['data' => $settings]);
    }

    /**
     * Update system settings in batch
     * 
     * @param SettingUpdateRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(SettingUpdateRequest $request)
    {
        $this->authorize('update', Setting::class);
        
        $this->service->updateBatch($request->settings);
        
        return response()->json(['message' => 'Settings updated successfully']);
    }
}