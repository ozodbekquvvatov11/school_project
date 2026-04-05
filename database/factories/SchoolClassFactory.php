<?php

namespace Database\Factories;

use App\Models\SchoolClass;
use App\Models\AcademicYear;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * School Class Factory
 * 
 * Generates fake school class data for seeding and testing.
 * 
 * @package Database\Factories
 */
class SchoolClassFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = SchoolClass::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $gradeLevel = $this->faker->numberBetween(1, 12);
        $name = "Grade " . $gradeLevel . " - " . $this->faker->unique()->word;

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'level' => $gradeLevel,
            'capacity' => 30,
            'section' => $this->faker->randomElement(['A', 'B', 'C', 'D']),
            'homeroom_teacher_id' => null,
            'academic_year_id' => AcademicYear::where('is_current', true)->first()?->id ?? AcademicYear::factory(),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}