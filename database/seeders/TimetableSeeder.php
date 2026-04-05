<?php

namespace Database\Seeders;

use App\Models\Timetable;
use App\Models\ClassSubjectTeacher;
use App\Models\AcademicYear;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Timetable Seeder
 * 
 * Seeds the database with conflict-free timetable entries for all class-subject assignments.
 * 
 * @package Database\Seeders
 */
class TimetableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $currentYear = AcademicYear::where('is_current', true)->first();
        $assignments = ClassSubjectTeacher::all();

        if ($assignments->isEmpty() || !$currentYear) {
            $this->command->warn("Assignments table is empty. Skipping Timetable Seeder.");
            return;
        }

        // Clear existing timetable entries
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        DB::table('timetables')->truncate();
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        $timeSlots = [
            ['start' => '08:00:00', 'end' => '09:00:00'],
            ['start' => '09:00:00', 'end' => '10:00:00'],
            ['start' => '10:30:00', 'end' => '11:30:00'],
            ['start' => '11:30:00', 'end' => '12:30:00'],
        ];

        foreach ($assignments as $assignment) {
            $scheduled = 0;
            $attempts = 0;

            while ($scheduled < 2 && $attempts < 15) {
                $attempts++;
                $day = rand(1, 5);
                $slot = $timeSlots[array_rand($timeSlots)];

                $busy = Timetable::where('academic_year_id', $currentYear->id)
                    ->where('day_of_week', $day)
                    ->where('start_time', $slot['start'])
                    ->where(function ($q) use ($assignment) {
                        $q->where('section_id', $assignment->section_id)
                            ->orWhere('teacher_id', $assignment->teacher_id);
                    })->exists();

                if (!$busy) {
                    Timetable::create([
                        'academic_year_id' => $currentYear->id,
                        'school_class_id' => $assignment->school_class_id,
                        'section_id' => $assignment->section_id,
                        'subject_id' => $assignment->subject_id,
                        'teacher_id' => $assignment->teacher_id,
                        'day_of_week' => $day,
                        'start_time' => $slot['start'],
                        'end_time' => $slot['end'],
                        'room_number' => 'Room ' . rand(101, 500),
                    ]);
                    $scheduled++;
                }
            }
        }

        $this->command->info('Conflict-free timetable built for all sections.');
    }
}