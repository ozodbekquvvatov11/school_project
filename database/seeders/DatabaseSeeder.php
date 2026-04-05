<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

/**
 * Database Seeder
 * 
 * Seeds the database with all required data in the correct order.
 * Maintains referential integrity by seeding parent tables first.
 * 
 * @package Database\Seeders
 */
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call([
            // Core lookups
            RoleSeeder::class,
            SettingSeeder::class,
            AcademicYearSeeder::class,
            GradingSchemeSeeder::class,
            GradingRangeSeeder::class,

            // User accounts and profiles
            UserSeeder::class,

            // Bulk teacher accounts
            TeacherSeeder::class,

            // Bulk students and parents
            StudentSeeder::class,

            // School structure
            SchoolClassSeeder::class,
            SectionSeeder::class,

            // Curriculum
            SubjectSeeder::class,

            // Assignments
            ClassSubjectTeacherSeeder::class,

            // Operational data
            TimetableSeeder::class,
            AttendanceSeeder::class,
            ExamSeeder::class,
            ExamScoreSeeder::class,

            // Supporting records
            StudentDocumentSeeder::class,
            StudentRemarkSeeder::class,
            BehaviorRecordSeeder::class,
            HomeworkSeeder::class,
            AnnouncementSeeder::class,
            NotificationSeeder::class,
        ]);
    }
}