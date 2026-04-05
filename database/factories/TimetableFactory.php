<?php

namespace Database\Factories;

use App\Models\Timetable;
use App\Models\AcademicYear;
use App\Models\ClassSubjectTeacher;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Timetable Factory
 * 
 * Generates fake timetable data for seeding and testing.
 * 
 * @package Database\Factories
 */
class TimetableFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Timetable::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $assignment = ClassSubjectTeacher::inRandomOrder()->first() ?? ClassSubjectTeacher::factory()->create();
        $startTime = fake()->randomElement(['08:00:00', '09:00:00', '10:30:00', '11:30:00']);

        return [
            'academic_year_id' => AcademicYear::where('is_current', true)->value('id') ?? AcademicYear::factory()->create(['is_current' => true])->id,
            'section_id' => $assignment->section_id,
            'subject_id' => $assignment->subject_id,
            'teacher_id' => $assignment->teacher_id,
            'day_of_week' => fake()->numberBetween(1, 5),
            'start_time' => $startTime,
            'end_time' => date('H:i:s', strtotime($startTime) + 3600),
            'room_number' => 'Room ' . fake()->numberBetween(101, 404),
        ];
    }
}