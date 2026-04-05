<?php

namespace Database\Factories;

use App\Models\GradingRange;
use App\Models\GradingScheme;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Grading Range Factory
 * 
 * Generates fake grading range data for seeding and testing.
 * 
 * @package Database\Factories
 */
class GradingRangeFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = GradingRange::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $min = $this->faker->numberBetween(0, 90);

        return [
            'grading_scheme_id' => GradingScheme::factory(),
            'grade_name' => $this->faker->randomElement(['A', 'B', 'C', 'D', 'F']),
            'min_percentage' => $min,
            'max_percentage' => $min + 9,
            'grade_points' => $this->faker->randomFloat(1, 0, 4.0),
            'remarks' => $this->faker->word(),
        ];
    }
}