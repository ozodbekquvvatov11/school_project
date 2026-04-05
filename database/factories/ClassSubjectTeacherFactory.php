<?php

namespace Database\Factories;

use App\Models\ClassSubjectTeacher;
use App\Models\Section;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\AcademicYear;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Class Subject Teacher Factory
 * 
 * Generates fake class-subject-teacher assignment data for seeding and testing.
 * 
 * @package Database\Factories
 */
class ClassSubjectTeacherFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = ClassSubjectTeacher::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $section = Section::inRandomOrder()->first() ?? Section::factory()->create();
        $subject = Subject::inRandomOrder()->first() ?? Subject::factory()->create();
        $teacher = Teacher::inRandomOrder()->first() ?? Teacher::factory()->create();
        $year = AcademicYear::where('is_current', true)->first() ?? AcademicYear::factory()->create(['is_current' => true]);

        return [
            'academic_year_id' => $year->id,
            'school_class_id' => $section->school_class_id,
            'section_id' => $section->id,
            'subject_id' => $subject->id,
            'teacher_id' => $teacher->id,
            'teaching_hours_per_week' => $this->faker->numberBetween(3, 30),
            'is_primary_teacher' => true,
        ];
    }
}