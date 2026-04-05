<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

/**
 * Setting Seeder
 * 
 * Seeds the database with essential system settings.
 * Generates additional random settings only in local environment.
 * 
 * @package Database\Seeders
 */
class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $defaults = [
            ['key' => 'school_name', 'value' => 'Uzbekistan International School', 'group' => 'general'],
            ['key' => 'school_email', 'value' => 'admin@school.uz', 'group' => 'general'],
            ['key' => 'current_term', 'value' => 'Term 1', 'group' => 'system'],
            ['key' => 'grading_locked', 'value' => '0', 'group' => 'system'],
        ];

        foreach ($defaults as $setting) {
            Setting::firstOrCreate(['key' => $setting['key']], $setting);
        }

        if (app()->environment('local')) {
            Setting::factory()->count(10)->create();
        }
    }
}