<?php

namespace Database\Factories;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Announcement Factory
 * 
 * Generates fake announcement data for seeding and testing.
 * 
 * @package Database\Factories
 */
class AnnouncementFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Announcement::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $target = $this->faker->randomElement(['all', 'teachers', 'parents', 'students']);

        return [
            'title' => $this->faker->sentence(rand(4, 8)),
            'content' => $this->faker->paragraph(rand(2, 4)),
            'user_id' => User::where('role_id', 1)->inRandomOrder()->first()?->id ?? User::factory(),
            'target_audience' => $target,
            'school_class_id' => null,
            'expires_at' => $this->faker->dateTimeBetween('+1 week', '+2 months'),
            'is_published' => $this->faker->boolean(90),
        ];
    }
}