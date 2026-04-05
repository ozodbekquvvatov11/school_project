<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ParentModel;
use App\Models\Student;
use Illuminate\Support\Facades\DB;

/**
 * Parent Seeder
 * 
 * Seeds the database with parents and their linked students.
 * Creates families with single children and siblings.
 * 
 * @package Database\Seeders
 */
class ParentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('⏳ Generating families and students...');

        DB::transaction(function () {
            // Create parents with exactly 1 child
            ParentModel::factory()
                ->count(2500)
                ->has(Student::factory()->count(1), 'students')
                ->create();

            $this->command->info('✅ Created 2,500 parents with single children.');

            // Create parents with exactly 2 children (siblings)
            ParentModel::factory()
                ->count(750)
                ->has(Student::factory()->count(2), 'students')
                ->create();

            $this->command->info('✅ Created 750 parents with two children.');
        });

        $this->command->info('🎉 Success! Students generated and linked to parents.');
    }
}