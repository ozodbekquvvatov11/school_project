<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Section;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\AcademicYear;
use App\Models\ClassSubjectTeacher;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\UniqueConstraintViolationException;

/**
 * Class Subject Teacher Seeder
 * 
 * Seeds the database with class-subject-teacher assignments.
 * Intelligently schedules teachers while respecting workload limits.
 * 
 * @package Database\Seeders
 */
class ClassSubjectTeacherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $academicYear = AcademicYear::where('is_current', true)->first();
        $teachers = Teacher::all();
        $subjects = Subject::all();
        $sections = Section::all();

        if (!$academicYear || $teachers->isEmpty() || $subjects->isEmpty() || $sections->isEmpty()) {
            $this->command->warn('Skipping: Missing Year, Teachers, Subjects, or Sections. Run those seeders first.');
            return;
        }

        $this->command->info('⏳ Calculating smart teaching schedules (Max 30 hours/week)...');

        // Clear existing assignments
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        DB::table('class_subject_teachers')->truncate();
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        $teacherHours = [];

        foreach ($teachers as $teacher) {
            $teacherHours[$teacher->id] = 0;
        }

        foreach ($sections as $section) {
            $assignedSubjects = $subjects->random(min(6, $subjects->count()));

            foreach ($assignedSubjects as $subject) {
                $hoursNeeded = rand(4, 6);

                $validTeachers = $teachers->filter(function ($t) use ($subject, $teacherHours, $hoursNeeded) {
                    $teachesSubject = in_array($subject->name, $t->subjects ?? []);
                    $hasTime = ($teacherHours[$t->id] + $hoursNeeded) <= 30;

                    return $teachesSubject && $hasTime;
                });

                $selectedTeacher = $validTeachers->count() > 0
                    ? $validTeachers->random()
                    : $teachers->where(fn($t) => $teacherHours[$t->id] < 30)->first() ?? $teachers->random();

                try {
                    ClassSubjectTeacher::create([
                        'academic_year_id' => $academicYear->id,
                        'school_class_id' => $section->school_class_id,
                        'section_id' => $section->id,
                        'subject_id' => $subject->id,
                        'teacher_id' => $selectedTeacher->id,
                        'teaching_hours_per_week' => $hoursNeeded,
                        'is_primary_teacher' => true,
                    ]);

                    $teacherHours[$selectedTeacher->id] += $hoursNeeded;

                } catch (UniqueConstraintViolationException $e) {
                    continue;
                } catch (\Exception $e) {
                    if ($e->getCode() == 23000) {
                        continue;
                    }
                    throw $e;
                }
            }
        }

        $this->command->info('✅ Class assignments created successfully.');
    }
}