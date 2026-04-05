<?php

namespace App\Services\Tracking;

use App\Models\User;
use App\Models\Student;
use App\Models\Attendance;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use App\Notifications\Tracking\StudentAbsentNotification;
use Carbon\Carbon;

/**
 * Attendance Service
 * 
 * Handles business logic for attendance operations including:
 * - Listing attendance records with filters
 * - Creating attendance records
 * - Updating attendance records
 * - Notifying students, parents, and administrators about absences
 * 
 * @package App\Services\Tracking
 */
class AttendanceService
{
    /**
     * Get a paginated list of attendance records with optional filters.
     *
     * @param array $filters
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function list(array $filters = [])
    {
        return Attendance::with(['student.user', 'recorder'])
            ->when(isset($filters['date']), fn($q) => $q->where('date', $filters['date']))
            ->when(isset($filters['student_id']), fn($q) => $q->where('student_id', $filters['student_id']))
            ->latest()
            ->paginate(20);
    }

    /**
     * Create a new attendance record.
     * Sends absence notifications if the student is marked absent.
     *
     * @param array $data
     * @return Attendance
     */
    public function create(array $data)
    {
        $attendance = Attendance::create([
            'student_id' => $data['student_id'],
            'date' => $data['date'],
            'status' => $data['status'],
            'remarks' => $data['remarks'] ?? null,
            'recorded_by' => Auth::id(),
        ]);

        if (strtolower($attendance->status) === 'absent') {
            $this->notifyAbsence($attendance);
        }

        return $attendance;
    }

    /**
     * Update an existing attendance record.
     * Sends absence notifications if status changes to absent.
     *
     * @param Attendance $attendance
     * @param array $data
     * @return Attendance
     */
    public function update(Attendance $attendance, array $data)
    {
        $oldStatus = strtolower($attendance->status);

        $attendance->update([
            'status' => $data['status'] ?? $attendance->status,
            'remarks' => $data['remarks'] ?? $attendance->remarks,
        ]);

        $newStatus = strtolower($attendance->status);

        if ($oldStatus !== 'absent' && $newStatus === 'absent') {
            $this->notifyAbsence($attendance);
        }

        return $attendance;
    }

    /**
     * Notify student, parents, and administrators about an absence.
     *
     * @param Attendance $attendance
     * @return void
     */
    private function notifyAbsence(Attendance $attendance): void
    {
        $student = Student::with(['user', 'parentModel.user'])->find($attendance->student_id);

        if (!$student) {
            return;
        }

        $studentName = $student->user?->full_name ?? 'your child';
        $formattedDate = Carbon::parse($attendance->date)->format('M j, Y');

        $usersToNotify = collect();

        if ($student->user) {
            $usersToNotify->push($student->user);
        }

        if ($student->parentModel && $student->parentModel->user) {
            $usersToNotify->push($student->parentModel->user);
        }

        // Include all administrators
        $admins = User::where('role_id', 1)->get();

        foreach ($admins as $admin) {
            $usersToNotify->push($admin);
        }

        $usersToNotify = $usersToNotify->unique('id');

        if ($usersToNotify->isNotEmpty()) {
            Notification::send(
                $usersToNotify,
                new StudentAbsentNotification($studentName, $formattedDate)
            );
        }
    }
}