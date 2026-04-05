<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use Illuminate\Database\Seeder;

/**
 * Academic Year Seeder
 * 
 * Seeds the database with academic years from 2020-2021 to 2026-2027.
 * Automatically detects and marks the current academic year.
 * Safe to re-run (idempotent).
 * 
 * @package Database\Seeders
 */
class AcademicYearSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $years = [
            ['name' => '2020-2021', 'start_date' => '2020-09-01', 'end_date' => '2021-06-30'],
            ['name' => '2021-2022', 'start_date' => '2021-09-01', 'end_date' => '2022-06-30'],
            ['name' => '2022-2023', 'start_date' => '2022-09-01', 'end_date' => '2023-06-30'],
            ['name' => '2023-2024', 'start_date' => '2023-09-01', 'end_date' => '2024-06-30'],
            ['name' => '2024-2025', 'start_date' => '2024-09-01', 'end_date' => '2025-06-30'],
            ['name' => '2025-2026', 'start_date' => '2025-09-01', 'end_date' => '2026-06-30'],
            ['name' => '2026-2027', 'start_date' => '2026-09-01', 'end_date' => '2027-06-30'],
        ];

        foreach ($years as $year) {
            $isCurrent = now()->between($year['start_date'], $year['end_date']);

            AcademicYear::firstOrCreate(
                ['name' => $year['name']],
                [
                    'start_date' => $year['start_date'],
                    'end_date' => $year['end_date'],
                    'description' => "Academic session {$year['name']}",
                    'is_active' => true,
                    'is_current' => $isCurrent,
                ]
            );
        }

        // Ensure exactly one year is marked as current
        $current = AcademicYear::where('is_current', true)->first();

        if (!$current) {
            AcademicYear::where('name', '2025-2026')->update(['is_current' => true]);
        }

        $this->command->info('✅ Academic years seeded successfully.');
    }
}