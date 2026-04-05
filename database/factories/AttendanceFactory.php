<?php

namespace Database\Factories;

use App\Models\Attendance;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Attendance Factory
 * 
 * Generates fake attendance data for seeding and testing.
 * 
 * @package Database\Factories
 */
class AttendanceFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Attendance::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'student_id' => Student::inRandomOrder()->first()?->id ?? Student::factory(),
            'recorded_by' => User::where('role_id', 2)->inRandomOrder()->first()?->id ?? User::factory()->create(['role_id' => 2]),
            'date' => $this->faker->dateTimeBetween('-30 days', 'now')->format('Y-m-d'),
            'status' => $this->faker->randomElement(['present', 'present', 'present', 'absent', 'late']),
            'remarks' => $this->faker->optional(0.1)->sentence(),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}