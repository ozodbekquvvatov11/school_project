<?php

namespace Database\Seeders;

use App\Models\Homework;
use App\Models\ClassSubjectTeacher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Homework Seeder
 * 
 * Seeds the database with homework assignments for each class-subject combination.
 * Homeworks are synced across all sections of the same class and subject.
 * 
 * @package Database\Seeders
 */
class HomeworkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $assignments = ClassSubjectTeacher::all();

        if ($assignments->isEmpty()) {
            $this->command->warn("Skipping Homework Seeder: No Class-Subject assignments found.");
            return;
        }

        $this->command->info("⏳ Generating class-wide homeworks...");

        DB::transaction(function () use ($assignments) {
            $groupedAssignments = $assignments->groupBy(function ($item) {
                return $item->school_class_id . '-' . $item->subject_id;
            });

            $totalHomeworks = 0;

            foreach ($groupedAssignments as $group) {
                $homeworkCount = rand(2, 3);

                for ($i = 0; $i < $homeworkCount; $i++) {
                    $baseHomework = Homework::factory()->make()->toArray();

                    foreach ($group as $assignment) {
                        Homework::create([
                            'school_class_id' => $assignment->school_class_id,
                            'section_id' => $assignment->section_id,
                            'subject_id' => $assignment->subject_id,
                            'teacher_id' => $assignment->teacher_id,
                            'title' => $baseHomework['title'],
                            'description' => $baseHomework['description'],
                            'due_date' => $baseHomework['due_date'],
                            'attachment_path' => $baseHomework['attachment_path'],
                            'status' => 'published',
                        ]);

                        $totalHomeworks++;
                    }
                }
            }

            $this->command->info("✅ Successfully generated {$totalHomeworks} homework assignments.");
        });
    }
}