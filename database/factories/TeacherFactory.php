<?php

namespace Database\Factories;

use App\Models\SchoolClass;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Teacher Factory
 * 
 * Generates fake teacher data for seeding and testing.
 * 
 * @package Database\Factories
 */
class TeacherFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Teacher::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $subjectWeights = [
            'Mathematics' => 25,
            'English' => 25,
            'Science' => 15,
            'History' => 15,
            'Physics' => 5,
            'Chemistry' => 5,
            'Biology' => 5,
            'Computer Science' => 5,
        ];

        $primarySubject = $this->getWeightedRandom($subjectWeights);

        $subjects = [$primarySubject];

        if (rand(1, 100) > 80) {
            $subjects[] = array_rand($subjectWeights);
            $subjects = array_unique($subjects);
        }

        $classNames = SchoolClass::inRandomOrder()
            ->limit(rand(2, 5))
            ->pluck('name')
            ->toArray();

        if (empty($classNames)) {
            $classNames = ['Grade 10', 'Grade 11'];
        }

        return [
            'user_id' => User::factory()->state(['role_id' => 2]),
            'phone' => $this->faker->phoneNumber(),
            'qualification' => $this->faker->randomElement([
                'B.Ed in ' . $primarySubject,
                'M.Ed',
                'PhD in ' . $primarySubject,
                'Masters in ' . $primarySubject,
                'BSc ' . $primarySubject,
                'MA ' . $primarySubject,
            ]),
            'joining_date' => $this->faker->dateTimeBetween('-10 years', 'now')->format('Y-m-d'),
            'status' => $this->faker->boolean(95) ? 'active' : 'inactive',
            'subjects' => $subjects,
            'classes_taught' => $classNames,
        ];
    }

    /**
     * Helper function to pick a subject based on its weight.
     *
     * @param array $weights
     * @return string
     */
    private function getWeightedRandom(array $weights): string
    {
        $rand = mt_rand(1, (int) array_sum($weights));

        foreach ($weights as $key => $value) {
            $rand -= $value;

            if ($rand <= 0) {
                return $key;
            }
        }

        return array_key_first($weights);
    }
}