<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Exam;
use App\Models\SchoolClass;

/**
 * Exam Seeder
 * 
 * Seeds the database with past and future exams for all classes.
 * 
 * @package Database\Seeders
 */
class ExamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $classes = SchoolClass::all();

        if ($classes->isEmpty()) {
            $this->command->warn("⚠️ No classes found! Skipping Exams.");
            return;
        }

        $this->command->info("⏳ Generating exams for {$classes->count()} classes...");

        foreach ($classes as $class) {
            // Create a past exam (completed)
            Exam::factory()->create([
                'school_class_id' => $class->id,
                'exam_date' => now()->subWeeks(rand(1, 8)),
                'status' => 'completed',
            ]);

            // Create a future exam (scheduled)
            Exam::factory()->create([
                'school_class_id' => $class->id,
                'exam_date' => now()->addWeeks(rand(1, 8)),
                'status' => 'scheduled',
            ]);
        }

        $this->command->info("✅ Exams seeded: {$classes->count()} completed and {$classes->count()} scheduled exams.");
    }
}