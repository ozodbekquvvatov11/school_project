<?php

namespace Database\Factories;

use App\Models\StudentRemark;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Student Remark Factory
 * 
 * Generates fake student remark data for seeding and testing.
 * 
 * @package Database\Factories
 */
class StudentRemarkFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = StudentRemark::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'student_id' => Student::inRandomOrder()->first()?->id ?? Student::factory(),
            'teacher_id' => Teacher::inRandomOrder()->first()?->id ?? Teacher::factory(),
            'remark' => $this->faker->randomElement([
                'Student is participating well in class discussions.',
                'Needs to focus more on completing homework on time.',
                'Excellent progress this term. Keep it up!',
                'Easily distracted lately. Please review the material at home.',
                'A joy to have in class. Always helpful to peers.',
                'Has shown great improvement in recent assignments.',
            ]) . ' ' . $this->faker->sentence(),
            'category' => $this->faker->randomElement(['academic', 'behavior', 'general', 'sports']),
            'is_private' => $this->faker->boolean(15),
            'created_at' => $this->faker->dateTimeBetween('-3 months', 'now'),
            'updated_at' => now(),
        ];
    }
}