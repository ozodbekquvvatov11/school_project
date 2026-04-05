<?php

namespace Database\Factories;

use App\Models\ExamScore;
use App\Models\Exam;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Exam Score Factory
 * 
 * Generates fake exam score data for seeding and testing.
 * 
 * @package Database\Factories
 */
class ExamScoreFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = ExamScore::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $exam = Exam::inRandomOrder()->first() ?? Exam::factory()->create();

        return [
            'exam_id' => $exam->id,
            'student_id' => Student::inRandomOrder()->first()?->id ?? Student::factory()->create()->id,
            'graded_by' => User::where('role_id', 2)->inRandomOrder()->first()?->id
                ?? User::factory()->create(['role_id' => 2])->id,
            'score' => $this->faker->randomFloat(2, 0, $exam->total_marks ?? 100),
            'teacher_remarks' => $this->faker->sentence(),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}