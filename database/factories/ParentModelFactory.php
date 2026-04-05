<?php

namespace Database\Factories;

use App\Models\ParentModel;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Parent Model Factory
 * 
 * Generates fake parent data for seeding and testing.
 * 
 * @package Database\Factories
 */
class ParentModelFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = ParentModel::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state(['role_id' => 3]),
            'phone' => $this->faker->phoneNumber(),
            'secondary_phone' => $this->faker->optional(0.4)->phoneNumber(),
            'address' => $this->faker->address(),
            'occupation' => $this->faker->jobTitle(),
            'relationship' => $this->faker->randomElement(['Father', 'Mother', 'Guardian']),
        ];
    }
}