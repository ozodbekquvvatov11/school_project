<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\BehaviorRecord;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Behavior Record Seeder
 * 
 * Seeds the database with behavior records for students.
 * 
 * @package Database\Seeders
 */
class BehaviorRecordSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $students = Student::all();
        $staffIds = User::whereIn('role_id', [1, 2])->pluck('id');

        if ($students->isEmpty() || $staffIds->isEmpty()) {
            $this->command->error("Skipping: Students or Staff missing. Seed UserSeeder and StudentSeeder first!");
            return;
        }

        $this->command->info("⏳ Generating behavior records for students...");

        DB::transaction(function () use ($students, $staffIds) {
            $totalRecords = 0;

            foreach ($students as $student) {
                $numberOfRecords = rand(1, 20);

                BehaviorRecord::factory()->count($numberOfRecords)->create([
                    'student_id' => $student->id,
                    'staff_id' => $staffIds->random(),
                ]);

                $totalRecords += $numberOfRecords;
            }

            $this->command->info("✅ Successfully generated {$totalRecords} behavior records.");
        });
    }
}