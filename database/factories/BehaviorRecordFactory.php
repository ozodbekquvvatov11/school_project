<?php

namespace Database\Factories;

use App\Models\BehaviorRecord;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Behavior Record Factory
 * 
 * Generates fake behavior record data for seeding and testing.
 * 
 * @package Database\Factories
 */
class BehaviorRecordFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = BehaviorRecord::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $isMerit = $this->faker->boolean(95);
        $type = $isMerit ? 'merit' : 'demerit';

        $meritCategories = [
            'Academic Excellence',
            'Helping a Peer',
            'School Spirit',
            'Perfect Attendance',
            'Leadership',
            'Homework Completed',
        ];

        $demeritCategories = [
            'Late to Class',
            'Disruptive Behavior',
            'Incomplete Homework',
            'Uniform Violation',
            'Disrespect',
            'Using Phone in Class',
        ];

        $category = $isMerit
            ? $this->faker->randomElement($meritCategories)
            : $this->faker->randomElement($demeritCategories);

        $points = $isMerit
            ? $this->faker->randomElement([5, 10, 15, 20])
            : $this->faker->randomElement([-5, -10, -15, -20]);

        return [
            'student_id' => Student::factory(),
            'staff_id' => User::whereIn('role_id', [1, 2])->inRandomOrder()->first()?->id ?? User::factory(),
            'type' => $type,
            'category' => $category,
            'points' => $points,
            'description' => $this->faker->sentence(rand(6, 12)),
            'record_date' => $this->faker->dateTimeBetween('-4 months', 'now'),
        ];
    }
}