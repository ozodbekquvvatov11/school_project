<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * Academic Year Factory
 * 
 * Generates fake academic year data for seeding and testing.
 * Automatically generates sequential years starting from 2020.
 * 
 * @package Database\Factories
 */
class AcademicYearFactory extends Factory
{
    /**
     * Starting year for the sequence.
     *
     * @var int
     */
    protected static $sequenceYear = 2020;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startYear = self::$sequenceYear++;
        $endYear = $startYear + 1;

        $startDate = Carbon::create($startYear, 9, 1);
        $endDate = Carbon::create($endYear, 6, 30);

        return [
            'name' => "{$startYear}-{$endYear}",
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate->format('Y-m-d'),
            'description' => "Academic session for {$startYear}-{$endYear}",
            'is_active' => true,
            'is_current' => now()->between($startDate, $endDate),
        ];
    }
}