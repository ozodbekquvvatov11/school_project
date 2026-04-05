<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\User;
use App\Models\SchoolClass;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Announcement Seeder
 * 
 * Seeds the database with announcements including general and class-specific ones.
 * 
 * @package Database\Seeders
 */
class AnnouncementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('role_id', 1)->first();

        if (!$admin) {
            $this->command->warn("Skipping AnnouncementSeeder: No Admin user found.");
            return;
        }

        $this->command->info("⏳ Generating 100 school announcements...");

        DB::transaction(function () use ($admin) {
            // Create 50 general announcements with random class links
            $randomClasses = SchoolClass::inRandomOrder()->limit(50)->get();

            foreach ($randomClasses as $randomClass) {
                Announcement::factory()->create([
                    'user_id' => $admin->id,
                    'school_class_id' => $randomClass->id,
                ]);
            }

            // Create 50 class-specific announcements
            $classes = SchoolClass::inRandomOrder()->limit(50)->get();
            $classAnnouncementCount = 0;

            foreach ($classes as $class) {
                $title = fake()->randomElement([
                    "Important: {$class->name} Schedule Change",
                    "Field Trip Reminder for {$class->name}",
                    "{$class->name} Room Assignment Update",
                    "Special Assembly for {$class->name} Students",
                ]);

                Announcement::factory()->create([
                    'user_id' => $admin->id,
                    'title' => $title,
                    'target_audience' => 'students',
                    'school_class_id' => $class->id,
                ]);

                $classAnnouncementCount++;
            }

            $this->command->info("✅ Announcements seeded: 50 General + {$classAnnouncementCount} Class-Specific records.");
        });
    }
}