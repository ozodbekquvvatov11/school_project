<?php

namespace App\Services\Setting;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

/**
 * Setting Service
 * 
 * Handles business logic for system settings operations including:
 * - Listing all settings grouped by category
 * - Batch updating multiple settings
 * - Retrieving settings by group
 * - Caching for performance optimization
 * 
 * @package App\Services\Setting
 */
class SettingService
{
    /**
     * Get all settings, grouped by their category.
     * Results are cached for performance.
     *
     * @return \Illuminate\Support\Collection
     */
    public function list()
    {
        return Cache::rememberForever('app_settings', function () {
            return Setting::all()->groupBy('group');
        });
    }

    /**
     * Update multiple settings at once.
     *
     * @param array $settings Key-value pairs ['key' => 'value']
     * @return void
     */
    public function updateBatch(array $settings): void
    {
        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        // Clear cache to load updated values
        Cache::forget('app_settings');
    }

    /**
     * Get a single group of settings (e.g., 'mail', 'general').
     *
     * @param string $group
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getByGroup(string $group)
    {
        return Setting::where('group', $group)->get();
    }
}