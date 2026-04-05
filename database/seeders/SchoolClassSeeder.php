<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\Section;
use App\Models\SchoolClass;
use App\Models\AcademicYear;
use App\Models\Teacher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * School Class Seeder
 * 
 * Seeds the database with 50 classes, each with 4 sections (A, B, C, D).
 * Assigns students to classes and sections.
 * 
 * @package Database\Seeders
 */
class SchoolClassSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $currentYear = AcademicYear::where('is_current', true)->first();
        $teachers = Teacher::all();

        if (!$currentYear) {
            $this->command->warn("Skipping Classes: No Active Academic Year found.");
            return;
        }

        $totalStudentsNeeded = 4000;
        $unassignedStudents = Student::whereNull('school_class_id')
            ->inRandomOrder()
            ->limit($totalStudentsNeeded)
            ->get();

        if ($unassignedStudents->count() < $totalStudentsNeeded) {
            $this->command->warn("⚠️ Warning: Not enough unassigned students.");
        }

        $studentChunks = $unassignedStudents->chunk(20)->values();
        $chunkIndex = 0;

        for ($i = 1; $i <= 50; $i++) {
            $gradeLevel = rand(1, 12);
            $className = "Grade {$gradeLevel} - " . Str::random(4);

            $schoolClass = SchoolClass::create([
                'name' => $className,
                'slug' => Str::slug($className),
                'level' => $gradeLevel,
                'section' => 'A',
                'capacity' => 80,
                'homeroom_teacher_id' => $teachers->isNotEmpty() ? $teachers->random()->id : null,
                'academic_year_id' => $currentYear->id,
            ]);

            $sections = ['A', 'B', 'C', 'D'];

            foreach ($sections as $sectionName) {
                $section = Section::create([
                    'school_class_id' => $schoolClass->id,
                    'name' => $sectionName,
                    'capacity' => 20,
                    'teacher_id' => $teachers->isNotEmpty() ? $teachers->random()->id : null,
                ]);

                if ($studentChunks->has($chunkIndex)) {
                    $studentIds = $studentChunks[$chunkIndex]->pluck('id');

                    Student::whereIn('id', $studentIds)->update([
                        'school_class_id' => $schoolClass->id,
                        'section_id' => $section->id,
                    ]);

                    $chunkIndex++;
                }
            }
        }

        $this->command->info("✅ Success! Created 50 classes with 4 sections each.");
    }
}