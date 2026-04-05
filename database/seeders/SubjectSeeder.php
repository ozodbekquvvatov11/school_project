<?php

namespace Database\Seeders;

use App\Models\Subject;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Subject Seeder
 * 
 * Seeds the database with standard academic subjects.
 * 
 * @package Database\Seeders
 */
class SubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subjects = [
            ['name' => 'Mathematics', 'type' => 'theory'],
            ['name' => 'Physics', 'type' => 'both'],
            ['name' => 'Chemistry', 'type' => 'both'],
            ['name' => 'Biology', 'type' => 'both'],
            ['name' => 'English Literature', 'type' => 'theory'],
            ['name' => 'World History', 'type' => 'theory'],
            ['name' => 'Geography', 'type' => 'theory'],
            ['name' => 'Computer Science', 'type' => 'practical'],
            ['name' => 'Physical Education', 'type' => 'practical'],
            ['name' => 'Fine Arts', 'type' => 'practical'],
            ['name' => 'Economics', 'type' => 'theory'],
            ['name' => 'Sociology', 'type' => 'theory'],
            ['name' => 'Accounting', 'type' => 'theory'],
            ['name' => 'Business Studies', 'type' => 'theory'],
            ['name' => 'Music', 'type' => 'practical'],
            ['name' => 'Student Orientation', 'type' => 'theory'],
        ];

        foreach ($subjects as $subject) {
            $codePrefix = strtoupper(substr($subject['name'], 0, 3));
            $code = $codePrefix . '-' . rand(100, 999);

            Subject::firstOrCreate(
                ['name' => $subject['name']],
                [
                    'code' => $code,
                    'type' => $subject['type'],
                    'is_active' => true,
                    'description' => "Standard curriculum for {$subject['name']}.",
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        $this->command->info('Subjects Seeded: ' . count($subjects) . ' subjects verified.');
    }
}