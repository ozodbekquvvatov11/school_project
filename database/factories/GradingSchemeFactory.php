<?php

namespace Database\Factories;

use App\Models\GradingScheme;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Grading Scheme Factory
 * 
 * Generates fake grading scheme data for seeding and testing.
 * 
 * @package Database\Factories
 */
class GradingSchemeFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = GradingScheme::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->words(2, true) . ' Grading',
            'description' => $this->faker->sentence(),
            'is_active' => $this->faker->boolean(90),
        ];
    }
}