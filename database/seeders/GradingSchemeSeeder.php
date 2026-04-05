<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\GradingScheme;

/**
 * Grading Scheme Seeder
 * 
 * Seeds the database with grading schemes including Standard, Percentage, and Pass/Fail.
 * 
 * @package Database\Seeders
 */
class GradingSchemeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $schemes = [
            [
                'name' => 'Standard Grading',
                'description' => 'Standard 4.0 Scale (A-F)',
            ],
            [
                'name' => 'Percentage Based',
                'description' => '0-100 Percentage Scale',
            ],
            [
                'name' => 'Pass/Fail',
                'description' => 'Binary Pass or Fail grading',
            ],
        ];

        foreach ($schemes as $scheme) {
            GradingScheme::firstOrCreate(
                ['name' => $scheme['name']],
                [
                    'description' => $scheme['description'],
                    'is_active' => true,
                ]
            );
        }

        $this->command->info('Grading Schemes seeded: ' . count($schemes) . ' schemes created.');
    }
}