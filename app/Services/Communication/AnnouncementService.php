<?php

namespace App\Services\Communication;

use App\Models\User;
use App\Models\Student;
use App\Models\Announcement;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Notifications\Communication\NewAnnouncementNotification;

/**
 * Announcement Service
 * 
 * Handles business logic for announcement operations including:
 * - Listing announcements with audience-based filtering
 * - Creating and updating announcements
 * - Notifying target audiences
 * - Deleting announcements
 * 
 * @package App\Services\Communication
 */
class AnnouncementService
{
    /**
     * Get a paginated list of announcements for a specific user.
     *
     * @param User $user
     * @param array $filters
     * @return LengthAwarePaginator
     */
    public function listForUser($user, array $filters = []): LengthAwarePaginator
    {
        $query = Announcement::with(['user', 'schoolClass'])
            ->where('is_published', true);

        if (!empty($filters['target_audience'])) {
            $query->where('target_audience', $filters['target_audience']);
        }

        if (!empty($filters['school_class_id'])) {
            $query->where('school_class_id', $filters['school_class_id']);
        }

        // Filter announcements based on user role
        if ($user->role_id !== 1) {
            $map = [2 => 'teachers', 3 => 'parents', 4 => 'students'];
            $audience = $map[$user->role_id] ?? 'none';

            $query->where(function ($q) use ($audience) {
                $q->where('target_audience', 'all')
                  ->orWhere('target_audience', $audience);
            });
        }

        return $query->latest()->paginate(10);
    }

    /**
     * Create a new announcement and notify the target audience.
     *
     * @param array $data
     * @return Announcement
     */
    public function create(array $data): Announcement
    {
        $data['user_id'] = Auth::id();

        if (empty($data['published_at']) && !empty($data['is_published'])) {
            $data['published_at'] = now();
        }

        $announcement = Announcement::create($data);

        $this->notifyTargetAudience($announcement);

        return $announcement;
    }

    /**
     * Update an existing announcement and notify the target audience.
     *
     * @param Announcement $announcement
     * @param array $data
     * @return Announcement
     */
    public function update(Announcement $announcement, array $data): Announcement
    {
        $announcement->update($data);

        $this->notifyTargetAudience($announcement);

        return $announcement->fresh();
    }

    /**
     * Delete an announcement.
     *
     * @param Announcement $announcement
     * @return void
     */
    public function delete(Announcement $announcement): void
    {
        $announcement->delete();
    }

    /**
     * Notify the target audience for an announcement.
     * Includes administrators in all notifications.
     *
     * @param Announcement $announcement
     * @return void
     */
    private function notifyTargetAudience(Announcement $announcement): void
    {
        $usersToNotify = collect();
        $audience = $announcement->target_audience;
        $classId = $announcement->school_class_id;

        if ($audience === 'all') {
            $usersToNotify = collect(User::all());
        } else {
            // Target specific class for students or parents
            if (!empty($classId) && in_array($audience, ['students', 'parents'])) {
                $students = Student::with(['user', 'parentModel.user'])
                    ->where('school_class_id', $classId)
                    ->get();

                foreach ($students as $student) {
                    if ($audience === 'students' && $student->user) {
                        $usersToNotify->push($student->user);
                    }
                    if ($audience === 'parents' && $student->parentModel?->user) {
                        $usersToNotify->push($student->parentModel->user);
                    }
                }
            } else {
                // Target by general role
                $roleMap = ['teachers' => 2, 'parents' => 3, 'students' => 4];

                if (isset($roleMap[$audience])) {
                    $users = User::where('role_id', $roleMap[$audience])->get();
                    $usersToNotify = $usersToNotify->merge($users);
                }
            }
        }

        // Always include administrators
        $admins = User::where('role_id', 1)->get();
        $usersToNotify = $usersToNotify->merge($admins);

        // Remove duplicate users
        $usersToNotify = $usersToNotify->unique('id');

        if ($usersToNotify->isNotEmpty()) {
            Notification::send(
                $usersToNotify,
                new NewAnnouncementNotification($announcement->title)
            );
        }
    }
}