<?php

namespace Database\Factories;

use App\Models\Homework;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Homework Factory
 * 
 * Generates fake homework data for seeding and testing.
 * 
 * @package Database\Factories
 */
class HomeworkFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Homework::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $titles = [
            'Chapter Review Questions',
            'Lab Report',
            'Essay Draft',
            'Math Problem Set',
            'Vocabulary Quiz',
            'History Timeline Project',
            'Science Experiment Log',
            'Reading Comprehension',
            'Algebra Practice',
            'Final Project Proposal',
            'Weekly Reflection Journal',
            'Group Presentation Prep',
        ];

        return [
            'title' => $this->faker->randomElement($titles) . ': ' . $this->faker->words(3, true),
            'description' => $this->faker->paragraph(3),
            'due_date' => $this->faker->dateTimeBetween('now', '+14 days')->format('Y-m-d'),
            'attachment_path' => $this->faker->boolean(20) ? 'homework/sample.pdf' : null,
            'status' => $this->faker->randomElement(['published', 'published', 'draft']),
        ];
    }
}