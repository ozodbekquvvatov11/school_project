<?php

namespace Database\Seeders;

use App\Models\Exam;
use App\Models\Student;
use App\Models\ExamScore;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Exam Score Seeder
 * 
 * Seeds the database with exam scores for completed exams.
 * Generates realistic scores with 70% pass rate.
 * 
 * @package Database\Seeders
 */
class ExamScoreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $completedExams = Exam::where('status', 'completed')->get();

        if ($completedExams->isEmpty()) {
            $this->command->warn("Skipping: No completed exams found. Run ExamSeeder first.");
            return;
        }

        $teacherIds = User::where('role_id', 2)->pluck('id');

        if ($teacherIds->isEmpty()) {
            $this->command->warn("Skipping: No teachers found to grade exams.");
            return;
        }

        $this->command->info('⏳ Grading completed exams...');

        DB::transaction(function () use ($completedExams, $teacherIds) {
            $scoresCount = 0;

            foreach ($completedExams as $exam) {
                $students = Student::where('school_class_id', $exam->school_class_id)->get();

                foreach ($students as $student) {
                    $isPassing = fake()->boolean(70);

                    if ($isPassing) {
                        $score = fake()->randomFloat(2, $exam->passing_marks, $exam->total_marks);
                    } else {
                        $score = fake()->randomFloat(2, 0, max(0, $exam->passing_marks - 1));
                    }

                    $graderId = $teacherIds->random();

                    ExamScore::firstOrCreate(
                        [
                            'exam_id' => $exam->id,
                            'student_id' => $student->id,
                        ],
                        [
                            'graded_by' => $graderId,
                            'score' => $score,
                            'teacher_remarks' => fake()->optional(0.4)->randomElement([
                                'Great job!',
                                'Needs study',
                                'Excellent progress',
                                'See me after class',
                                'Good effort',
                            ]),
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]
                    );

                    $scoresCount++;
                }
            }

            $this->command->info("✅ Successfully graded {$scoresCount} exams.");
        });
    }
}