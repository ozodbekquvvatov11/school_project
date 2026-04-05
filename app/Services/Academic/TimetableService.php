<?php

namespace App\Services\Academic;

use App\Models\User;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\ParentModel;
use App\Models\Timetable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Notification;
use App\Notifications\Academic\TimetableUpdatedNotification;

/**
 * Timetable Service
 * 
 * Handles business logic for timetable operations including:
 * - Retrieving personal schedules based on user roles
 * - Section and teacher schedule management
 * - Creating and deleting timetable entries
 * - Sending notifications to affected students
 * 
 * @package App\Services\Academic
 */
class TimetableService
{
    /**
     * Day mapping for notifications
     *
     * @var array
     */
    protected array $days = [
        1 => 'Monday',
        2 => 'Tuesday',
        3 => 'Wednesday',
        4 => 'Thursday',
        5 => 'Friday',
        6 => 'Saturday',
        7 => 'Sunday',
    ];

    /**
     * Get personal timetable for authenticated user
     *
     * Returns schedules based on user role:
     * - Admin: Empty collection (admins use section search)
     * - Teacher: Classes they teach
     * - Parent: Schedules of all their children
     * - Student: Their own section schedule
     *
     * @param User $user
     * @return Collection
     */
    public function getMyTimetable(User $user): Collection
    {
        // Teacher role - return classes they teach
        if ($user->role_id == 2) {
            $teacher = Teacher::where('user_id', $user->id)->first();

            if (!$teacher) {
                return collect();
            }

            return Timetable::with(['subject', 'teacher.user', 'section.schoolClass'])
                ->where('teacher_id', $teacher->id)
                ->orderBy('day_of_week')
                ->orderBy('start_time')
                ->get();
        }

        // Parent role - return schedules for all children
        if ($user->role_id == 3) {
            $parent = ParentModel::where('user_id', $user->id)->first();

            if (!$parent) {
                return collect();
            }

            $sectionIds = Student::where('parent_model_id', $parent->id)
                ->pluck('section_id');

            return Timetable::with(['subject', 'teacher.user', 'section.schoolClass'])
                ->whereIn('section_id', $sectionIds)
                ->orderBy('day_of_week')
                ->orderBy('start_time')
                ->get();
        }

        // Student role - return their section schedule
        if ($user->role_id == 4) {
            $student = Student::where('user_id', $user->id)->first();

            if (!$student || !$student->section_id) {
                return collect();
            }

            return Timetable::with(['subject', 'teacher.user', 'section.schoolClass'])
                ->where('section_id', $student->section_id)
                ->orderBy('day_of_week')
                ->orderBy('start_time')
                ->get();
        }

        // Admin role - use section search endpoint instead
        return collect();
    }

    /**
     * Get schedule for a specific section
     *
     * @param int $sectionId
     * @param int $yearId
     * @return Collection
     */
    public function getSectionSchedule(int $sectionId, int $yearId): Collection
    {
        return Timetable::with(['subject', 'teacher.user'])
            ->where('section_id', $sectionId)
            ->where('academic_year_id', $yearId)
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();
    }

    /**
     * Get schedule for a specific teacher
     *
     * @param int $teacherId
     * @param int $yearId
     * @return Collection
     */
    public function getTeacherSchedule(int $teacherId, int $yearId): Collection
    {
        return Timetable::with(['subject', 'section.schoolClass'])
            ->where('teacher_id', $teacherId)
            ->where('academic_year_id', $yearId)
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();
    }

    /**
     * Create a new timetable entry and notify students
     *
     * @param array $data
     * @return Timetable
     */
    public function create(array $data): Timetable
    {
        $timetable = Timetable::create($data);
        $timetable->load('section.schoolClass');

        $this->notifyStudents($timetable);

        return $timetable;
    }

    /**
     * Delete a timetable entry
     *
     * @param Timetable $timetable
     * @return void
     */
    public function delete(Timetable $timetable): void
    {
        $timetable->delete();
    }

    /**
     * Notify students when a new timetable entry is created
     *
     * @param Timetable $timetable
     * @return void
     */
    protected function notifyStudents(Timetable $timetable): void
    {
        $schoolClassName = $timetable->section?->schoolClass?->name ?? 'Class';
        $sectionName = $timetable->section?->name ?? 'Section';
        $className = "{$schoolClassName} - {$sectionName}";

        $dayString = $this->days[$timetable->day_of_week] ?? 'a new day';

        $students = Student::with('user')
            ->where('section_id', $timetable->section_id)
            ->get();

        $usersToNotify = $students->pluck('user')->filter();

        if ($usersToNotify->isNotEmpty()) {
            Notification::send(
                $usersToNotify,
                new TimetableUpdatedNotification($className, $dayString)
            );
        }
    }
}