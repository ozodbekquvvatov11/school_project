<?php

namespace Database\Factories;

use App\Models\Section;
use App\Models\SchoolClass;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Section Factory
 * 
 * Generates fake section data for seeding and testing.
 * 
 * @package Database\Factories
 */
class SectionFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Section::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->randomElement(['A', 'B', 'C', 'D']),
            'capacity' => $this->faker->numberBetween(25, 40),
            'is_active' => true,
            'school_class_id' => SchoolClass::factory(),
            'teacher_id' => Teacher::inRandomOrder()->first()?->id ?? Teacher::factory(),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}