<?php

namespace App\Services\Admin;

use App\Models\User;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\SchoolClass;
use Illuminate\Support\Facades\Schema;

/**
 * Dashboard Service
 * 
 * Handles business logic for dashboard operations including:
 * - Overview data with role-based statistics
 * - Chart data for visualizations
 * - Recent activities
 * - Upcoming events
 * - Global search functionality
 * 
 * @package App\Services
 */
class DashboardService
{
    /**
     * Get overview data for the authenticated user based on role.
     *
     * @param User $user
     * @return array
     */
    public function getOverviewData($user): array
    {
        $roleId = (int) $user->role_id;
        $roleName = $this->getRoleName($roleId);

        $response = [
            'role' => $roleName,
            'counts' => [],
            'recent_users' => [],
            'attendance_rate' => 0,
        ];

        // Admin overview
        if ($roleId === 1) {
            $response['counts'] = [
                'users' => User::count(),
                'students' => Student::count(),
                'teachers' => Teacher::count(),
                'classes' => SchoolClass::count(),
            ];
            $response['attendance_rate'] = 96;

            $response['recent_users'] = User::orderBy('created_at', 'desc')
                ->take(5)
                ->get()
                ->map(function ($u) {
                    return [
                        'full_name' => $u->full_name ?? $u->name ?? ($u->first_name . ' ' . $u->last_name) ?? $u->email,
                        'email' => $u->email,
                        'role_id' => $u->role_id,
                        'joined' => $u->created_at->diffForHumans(),
                    ];
                });
        }
        // Teacher overview
        elseif ($roleId === 2) {
            $response['counts'] = [
                'classes' => 4,
                'pending_homework' => 12,
            ];
        }
        // Parent overview
        elseif ($roleId === 3) {
            $response['counts'] = [
                'children' => 2,
            ];
        }
        // Student overview
        elseif ($roleId === 4) {
            $response['counts'] = [
                'due_homework' => 3,
                'upcoming_exams' => 2,
            ];
            $response['attendance_rate'] = 98;
        }

        return $response;
    }

    /**
     * Get chart data for dashboard visualizations.
     *
     * @param User $user
     * @param string $period
     * @return array
     */
    public function getChartData($user, $period = 'monthly'): array
    {
        return [];
    }

    /**
     * Get recent activities for the dashboard.
     *
     * @param User $user
     * @param int $limit
     * @return array
     */
    public function getRecentActivities($user, $limit = 5): array
    {
        return [];
    }

    /**
     * Get upcoming events for the dashboard.
     *
     * @param User $user
     * @return array
     */
    public function getUpcomingEvents($user): array
    {
        return [];
    }

    /**
     * Perform global search across users and classes.
     *
     * @param string $query
     * @param string $filter
     * @return array
     */
    public function globalSearch($query, $filter = 'all'): array
    {
        $results = [];

        if (empty($query)) {
            return $results;
        }

        // Search users
        if (in_array($filter, ['all', 'users'])) {
            $userQuery = User::query();

            if (Schema::hasColumn('users', 'first_name')) {
                $userQuery->where('first_name', 'LIKE', "%{$query}%")
                    ->orWhere('last_name', 'LIKE', "%{$query}%");
            } elseif (Schema::hasColumn('users', 'name')) {
                $userQuery->where('name', 'LIKE', "%{$query}%");
            }

            $userQuery->orWhere('email', 'LIKE', "%{$query}%");

            $users = $userQuery->take(5)->get();

            foreach ($users as $u) {
                $results[] = [
                    'type' => 'User',
                    'title' => $u->full_name ?? $u->name ?? ($u->first_name . ' ' . $u->last_name) ?? $u->email,
                    'subtitle' => ucfirst($this->getRoleName($u->role_id)) . ' | ' . $u->email,
                    'url' => '#',
                    'icon' => 'fa-user',
                ];
            }
        }

        // Search classes
        if (in_array($filter, ['all', 'classes'])) {
            $classQuery = SchoolClass::query();

            if (Schema::hasColumn('school_classes', 'name')) {
                $classQuery->where('name', 'LIKE', "%{$query}%");
            } elseif (Schema::hasColumn('school_classes', 'class_name')) {
                $classQuery->where('class_name', 'LIKE', "%{$query}%");
            }

            $classes = $classQuery->take(5)->get();

            foreach ($classes as $c) {
                $results[] = [
                    'type' => 'Class',
                    'title' => $c->name ?? $c->class_name ?? 'Class',
                    'subtitle' => 'Academic Curriculum',
                    'url' => '/admin/academic/classes',
                    'icon' => 'fa-chalkboard',
                ];
            }
        }

        return $results;
    }

    /**
     * Get role name from role ID.
     *
     * @param int $id
     * @return string
     */
    private function getRoleName(int $id): string
    {
        $map = [
            1 => 'admin',
            2 => 'teacher',
            3 => 'parent',
            4 => 'student',
        ];

        return $map[$id] ?? 'unknown';
    }
}