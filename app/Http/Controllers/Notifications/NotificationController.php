<?php

namespace App\Http\Controllers\Notifications;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

/**
 * Notification Controller
 * 
 * Handles all notification operations including:
 * - Fetching unread notifications
 * - Marking individual notifications as read
 * - Marking all notifications as read
 * 
 * @package App\Http\Controllers\Notifications
 */
class NotificationController extends Controller
{
    /**
     * Get all unread notifications for the authenticated user
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function unread(Request $request)
    {
        $notifications = $request->user()->unreadNotifications;

        return response()->json($notifications);
    }

    /**
     * Mark a specific notification as read
     * 
     * @param Request $request
     * @param string $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function markAsRead(Request $request, $id)
    {
        $notification = $request->user()->notifications()->find($id);

        if ($notification) {
            $notification->markAsRead();
        }

        return response()->json(['success' => true]);
    }

    /**
     * Mark all notifications as read for the authenticated user
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function markAllAsRead(Request $request)
    {
        $request->user()->unreadNotifications->markAsRead();

        return response()->json(['success' => true]);
    }
}