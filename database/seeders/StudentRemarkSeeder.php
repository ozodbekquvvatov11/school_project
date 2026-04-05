<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\StudentRemark;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Student Remark Seeder
 * 
 * Seeds the database with teacher remarks for students.
 * 
 * @package Database\Seeders
 */
class StudentRemarkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $students = Student::all();
        $teacherIds = Teacher::pluck('id');

        if ($students->isEmpty() || $teacherIds->isEmpty()) {
            $this->command->warn("⚠️ Skipping Remarks: Missing Students or Teachers.");
            return;
        }

        $this->command->info("⏳ Generating remarks for students...");

        DB::transaction(function () use ($students, $teacherIds) {
            $totalRemarks = 0;

            foreach ($students as $student) {
                $remarkCount = rand(1, 3);

                StudentRemark::factory()->count($remarkCount)->create([
                    'student_id' => $student->id,
                    'teacher_id' => $teacherIds->random(),
                ]);

                $totalRemarks += $remarkCount;
            }

            $this->command->info("✅ Successfully generated {$totalRemarks} teacher remarks.");
        });
    }
}