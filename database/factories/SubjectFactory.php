<?php

namespace Database\Factories;

use App\Models\Subject;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * Subject Factory
 * 
 * Generates fake subject data for seeding and testing.
 * 
 * @package Database\Factories
 */
class SubjectFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Subject::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->word() . ' ' . fake()->randomElement(['Studies', 'Basics', 'Advanced', 'Analysis']);
        $code = strtoupper(substr($name, 0, 3)) . '-' . fake()->unique()->numberBetween(100, 999);

        return [
            'name' => ucfirst($name),
            'code' => $code,
            'type' => fake()->randomElement(['theory', 'practical', 'both', 'elective']),
            'is_active' => fake()->boolean(90),
            'description' => fake()->sentence(),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}