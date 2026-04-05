<?php

namespace Database\Seeders;

use App\Models\Section;
use App\Models\Teacher;
use Illuminate\Database\Seeder;

/**
 * Section Seeder
 * 
 * Assigns teachers to sections that are missing a class teacher.
 * 
 * @package Database\Seeders
 */
class SectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teachers = Teacher::all();

        if ($teachers->isEmpty()) {
            $this->command->warn("Skipping Section Updates: No teachers found.");
            return;
        }

        $unassignedSections = Section::whereNull('teacher_id')->get();

        if ($unassignedSections->isEmpty()) {
            $this->command->info("All sections already have a Class Teacher assigned.");
            return;
        }

        foreach ($unassignedSections as $section) {
            $section->update([
                'teacher_id' => $teachers->random()->id,
            ]);
        }

        $this->command->info("Assigned teachers to {$unassignedSections->count()} sections.");
    }
}