<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Student;
use App\Models\ParentModel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Student Seeder
 * 
 * Seeds the database with students and their parent relationships.
 * Creates families with single children and siblings.
 * 
 * @package Database\Seeders
 */
class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info("⏳ Generating students and parents...");

        DB::transaction(function () {
            // Create families with exactly 1 child
            for ($i = 0; $i < 2500; $i++) {
                $this->createFamily(1);
            }
            $this->command->info("✅ 2,500 single-child families created.");

            // Create families with exactly 2 children
            for ($i = 0; $i < 750; $i++) {
                $this->createFamily(2);
            }
            $this->command->info("✅ 750 two-child families created.");
        });

        $this->command->info("🎉 All students successfully generated.");
    }

    /**
     * Helper function to generate a parent and link a number of children.
     *
     * @param int $childCount
     * @return void
     */
    private function createFamily(int $childCount): void
    {
        $parentUser = User::factory()->create(['role_id' => 3]);

        $parentProfile = ParentModel::create([
            'user_id' => $parentUser->id,
            'phone' => fake()->phoneNumber(),
            'address' => fake()->address(),
            'occupation' => fake()->jobTitle(),
            'relationship' => fake()->randomElement(['Father', 'Mother', 'Guardian']),
        ]);

        for ($j = 0; $j < $childCount; $j++) {
            $studentUser = User::factory()->create(['role_id' => 4]);

            Student::factory()->create([
                'user_id' => $studentUser->id,
                'parent_model_id' => $parentProfile->id,
                'school_class_id' => null,
                'section_id' => null,
            ]);
        }
    }
}