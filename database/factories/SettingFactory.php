<?php

namespace Database\Factories;

use App\Models\Setting;
use Illuminate\Database\Eloquent\Factories\Factory;

class SettingFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Setting::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Using unique() prevents duplicate key errors during testing
            'key'   => $this->faker->unique()->word() . '_' . $this->faker->numberBetween(1, 10000),
            'value' => $this->faker->sentence(),
            'group' => $this->faker->randomElement(['general', 'mail', 'system', 'sms']),
        ];
    }
}