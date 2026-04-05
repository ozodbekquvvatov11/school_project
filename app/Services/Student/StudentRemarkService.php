<?php

namespace App\Services\Student;

use App\Models\Student;
use App\Models\StudentRemark;
use App\Models\User;
use App\Models\Teacher;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Notification;
use App\Notifications\Student\NewStudentRemarkNotification;

/**
 * Student Remark Service
 * 
 * Handles business logic for student remark operations including:
 * - Listing remarks with privacy filtering
 * - Creating remarks with automatic teacher linking
 * - Deleting remarks
 * - Notifying students and parents about new remarks
 * 
 * @package App\Services\Student
 */
class StudentRemarkService
{
    /**
     * Get remarks for a specific student with privacy filtering.
     *
     * @param int $studentId
     * @param User $user
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function listForStudent(int $studentId, User $user)
    {
        $query = StudentRemark::where('student_id', $studentId)
            ->with(['teacher.user'])
            ->latest();

        // Parents cannot see private remarks
        if ($user->role_id === 3) {
            $query->where('is_private', false);
        }

        return $query->get();
    }

    /**
     * Create a new student remark.
     *
     * @param array $data
     * @param User $user
     * @return StudentRemark
     */
    public function create(array $data, User $user): StudentRemark
    {
        $teacherId = null;

        if ($user->role_id === 2) {
            $teacher = Teacher::where('user_id', $user->id)->first();
            $teacherId = $teacher?->id;
        }

        $isPrivate = $data['is_private'] ?? false;

        $remark = StudentRemark::create([
            'student_id' => $data['student_id'],
            'teacher_id' => $teacherId,
            'remark' => $data['remark'],
            'category' => $data['category'] ?? 'general',
            'is_private' => $isPrivate,
        ]);

        // Only notify for non-private remarks
        if (!$isPrivate) {
            $this->notifyNewRemark($remark);
        }

        return $remark;
    }

    /**
     * Delete a student remark.
     *
     * @param StudentRemark $remark
     * @return void
     */
    public function delete(StudentRemark $remark): void
    {
        $remark->delete();
    }

    /**
     * Notify student and parents about a new remark.
     *
     * @param StudentRemark $remark
     * @return void
     */
    private function notifyNewRemark(StudentRemark $remark): void
    {
        $student = Student::with(['user', 'parentModel.user'])->find($remark->student_id);

        if (!$student) {
            return;
        }

        $studentName = $student->user?->full_name ?? $student->user?->name ?? 'your child';
        $preview = Str::limit($remark->remark, 30);

        $usersToNotify = collect();

        if ($student->user) {
            $usersToNotify->push($student->user);
        }

        if ($student->parentModel?->user) {
            $usersToNotify->push($student->parentModel->user);
        }

        $usersToNotify = $usersToNotify->unique('id');

        if ($usersToNotify->isNotEmpty()) {
            Notification::send(
                $usersToNotify,
                new NewStudentRemarkNotification($preview, $studentName)
            );
        }
    }
}