<?php

namespace Database\Factories;

use App\Models\Exam;
use App\Models\AcademicYear;
use App\Models\SchoolClass;
use App\Models\Subject;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Exam Factory
 * 
 * Generates fake exam data for seeding and testing.
 * 
 * @package Database\Factories
 */
class ExamFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Exam::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $examDate = $this->faker->dateTimeBetween('-2 months', '+2 months');
        $isPast = $examDate < now();
        $totalMarks = $this->faker->randomElement([50, 100]);

        $hasClasses = SchoolClass::exists();
        $hasSubjects = Subject::exists();
        $hasYears = AcademicYear::exists();

        return [
            'name' => $this->faker->randomElement([
                'Midterm Exam',
                'Final Exam',
                'Unit Test 1',
                'Unit Test 2',
                'Pop Quiz',
            ]),
            'academic_year_id' => $hasYears
                ? AcademicYear::inRandomOrder()->first()->id
                : AcademicYear::factory(),
            'school_class_id' => $hasClasses
                ? SchoolClass::inRandomOrder()->first()->id
                : SchoolClass::factory(),
            'subject_id' => $hasSubjects
                ? Subject::inRandomOrder()->first()->id
                : Subject::factory(),
            'exam_date' => $examDate->format('Y-m-d'),
            'start_time' => $this->faker->randomElement(['09:00', '10:00', '13:00']),
            'total_marks' => $totalMarks,
            'passing_marks' => intval($totalMarks * 0.40),
            'description' => $this->faker->sentence(),
            'status' => $isPast ? 'completed' : 'scheduled',
        ];
    }
}