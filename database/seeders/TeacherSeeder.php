<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Teacher;
use Illuminate\Support\Facades\DB;

/**
 * Teacher Seeder
 * 
 * Seeds the database with teachers based on calculated faculty requirements.
 * 
 * @package Database\Seeders
 */
class TeacherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('⏳ Calculating faculty requirements...');

        $totalTeachersNeeded = 250;

        DB::transaction(function () use ($totalTeachersNeeded) {
            $currentCount = Teacher::count();

            if ($currentCount < $totalTeachersNeeded) {
                $needed = $totalTeachersNeeded - $currentCount;

                $this->command->info("Creating {$needed} teachers...");

                Teacher::factory()->count($needed)->create();
            } else {
                $this->command->info("✅ You already have {$currentCount} teachers.");
            }
        });

        $this->command->info("🎉 Success! Faculty ready with {$totalTeachersNeeded} teachers.");
    }
}