<?php

namespace App\Services\Tracking;

use App\Models\Student;
use App\Models\BehaviorRecord;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Notifications\Tracking\BehaviorMeritAwardedNotification;
use App\Notifications\Tracking\BehaviorDemeritIssuedNotification;

/**
 * Behavior Record Service
 * 
 * Handles business logic for behavior record operations including:
 * - Listing behavior records with search and filters
 * - Creating, updating, and deleting behavior records
 * - Notifying students and parents about merits and demerits
 * 
 * @package App\Services\Tracking
 */
class BehaviorRecordService
{
    /**
     * Get a paginated list of behavior records with optional filters.
     *
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function list(array $filters = []): LengthAwarePaginator
    {
        return BehaviorRecord::with(['student.user', 'staff'])
            ->when(!empty($filters['type']), fn($q) => $q->where('type', $filters['type']))
            ->when(!empty($filters['search']), function ($q) use ($filters) {
                $search = $filters['search'];

                $q->where(function ($query) use ($search) {
                    $query->whereHas('student.user', function ($userQuery) use ($search) {
                        $userQuery->where('full_name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    })
                        ->orWhere('category', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->latest('record_date')
            ->paginate(15);
    }

    /**
     * Create a new behavior record and send notifications.
     *
     * @param array $data
     * @return BehaviorRecord
     */
    public function create(array $data): BehaviorRecord
    {
        $data['staff_id'] = Auth::id();
        $record = BehaviorRecord::create($data);

        $this->notifyBehavior($record);

        return $record;
    }

    /**
     * Update an existing behavior record.
     *
     * @param BehaviorRecord $record
     * @param array $data
     * @return BehaviorRecord
     */
    public function update(BehaviorRecord $record, array $data): BehaviorRecord
    {
        $record->update($data);

        return $record->fresh(['student.user', 'staff']);
    }

    /**
     * Delete a behavior record.
     *
     * @param BehaviorRecord $record
     * @return void
     */
    public function delete(BehaviorRecord $record): void
    {
        $record->delete();
    }

    /**
     * Notify student and parents about a behavior record.
     *
     * @param BehaviorRecord $record
     * @return void
     */
    private function notifyBehavior(BehaviorRecord $record): void
    {
        $student = Student::with(['user', 'parentModel.user'])->find($record->student_id);

        if (!$student) {
            return;
        }

        $studentName = $student->user?->full_name ?? $student->user?->name ?? 'your child';
        $usersToNotify = collect();

        if ($student->user) {
            $usersToNotify->push($student->user);
        }

        if ($student->parentModel?->user) {
            $usersToNotify->push($student->parentModel->user);
        }

        $usersToNotify = $usersToNotify->unique('id');

        if ($usersToNotify->isNotEmpty()) {
            if (strtolower($record->type) === 'merit') {
                Notification::send(
                    $usersToNotify,
                    new BehaviorMeritAwardedNotification($studentName, $record->points, $record->category)
                );
            } else {
                Notification::send(
                    $usersToNotify,
                    new BehaviorDemeritIssuedNotification($studentName, $record->points, $record->category)
                );
            }
        }
    }
}