<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\GradingScheme;
use App\Models\GradingRange;

/**
 * Grading Range Seeder
 * 
 * Seeds the database with standard grading ranges from A+ to F.
 * 
 * @package Database\Seeders
 */
class GradingRangeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $scheme = GradingScheme::firstOrCreate(
            ['name' => 'Standard Grading'],
            ['description' => 'Default 4.0 scale system']
        );

        $ranges = [
            ['grade_name' => 'A+', 'min_percentage' => 97, 'max_percentage' => 100, 'grade_points' => 4.0, 'remarks' => 'Excellent'],
            ['grade_name' => 'A', 'min_percentage' => 93, 'max_percentage' => 96.99, 'grade_points' => 4.0, 'remarks' => 'Very Good'],
            ['grade_name' => 'A-', 'min_percentage' => 90, 'max_percentage' => 92.99, 'grade_points' => 3.7, 'remarks' => 'Good'],
            ['grade_name' => 'B+', 'min_percentage' => 87, 'max_percentage' => 89.99, 'grade_points' => 3.3, 'remarks' => 'Above Average'],
            ['grade_name' => 'B', 'min_percentage' => 83, 'max_percentage' => 86.99, 'grade_points' => 3.0, 'remarks' => 'Average'],
            ['grade_name' => 'B-', 'min_percentage' => 80, 'max_percentage' => 82.99, 'grade_points' => 2.7, 'remarks' => 'Average'],
            ['grade_name' => 'C+', 'min_percentage' => 77, 'max_percentage' => 79.99, 'grade_points' => 2.3, 'remarks' => 'Below Average'],
            ['grade_name' => 'C', 'min_percentage' => 73, 'max_percentage' => 76.99, 'grade_points' => 2.0, 'remarks' => 'Satisfactory'],
            ['grade_name' => 'C-', 'min_percentage' => 70, 'max_percentage' => 72.99, 'grade_points' => 1.7, 'remarks' => 'Needs Improvement'],
            ['grade_name' => 'D', 'min_percentage' => 60, 'max_percentage' => 69.99, 'grade_points' => 1.0, 'remarks' => 'Poor'],
            ['grade_name' => 'F', 'min_percentage' => 0, 'max_percentage' => 59.99, 'grade_points' => 0.0, 'remarks' => 'Fail'],
        ];

        foreach ($ranges as $range) {
            GradingRange::firstOrCreate(
                [
                    'grading_scheme_id' => $scheme->id,
                    'grade_name' => $range['grade_name'],
                ],
                [
                    'min_percentage' => $range['min_percentage'],
                    'max_percentage' => $range['max_percentage'],
                    'grade_points' => $range['grade_points'],
                    'remarks' => $range['remarks'],
                ]
            );
        }

        $this->command->info('Grading Scheme seeded: Standard Grading with A-F ranges.');
    }
}