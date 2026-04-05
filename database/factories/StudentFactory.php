<?php

namespace Database\Factories;

use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Student Factory
 * 
 * Generates fake student data for seeding and testing.
 * 
 * @package Database\Factories
 */
class StudentFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Student::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state(['role_id' => 4]),
            'parent_model_id' => null,
            'school_class_id' => null,
            'section_id' => null,
            'phone' => $this->faker->phoneNumber(),
            'address' => $this->faker->address(),
            'gender' => $this->faker->randomElement(['male', 'female']),
            'birth_date' => $this->faker->dateTimeBetween('-16 years', '-6 years')->format('Y-m-d'),
            'status' => 'active',
            'avatar' => null,
        ];
    }
}