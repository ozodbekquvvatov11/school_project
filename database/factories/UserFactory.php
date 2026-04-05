<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * User Factory
 * 
 * Generates fake user data for seeding and testing.
 * 
 * @package Database\Factories
 */
class UserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'full_name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'remember_token' => Str::random(10),
            'role_id' => 4,
            'is_active' => true,
        ];
    }

    /**
     * Set the user role to student.
     *
     * @return static
     */
    public function student(): static
    {
        return $this->state(fn(array $attributes) => ['role_id' => 4]);
    }

    /**
     * Set the user role to teacher.
     *
     * @return static
     */
    public function teacher(): static
    {
        return $this->state(fn(array $attributes) => ['role_id' => 2]);
    }

    /**
     * Set the user role to admin.
     *
     * @return static
     */
    public function admin(): static
    {
        return $this->state(fn(array $attributes) => ['role_id' => 1]);
    }

    /**
     * Set the user role to parent.
     *
     * @return static
     */
    public function parent(): static
    {
        return $this->state(fn(array $attributes) => ['role_id' => 3]);
    }
}