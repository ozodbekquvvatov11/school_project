<?php

namespace App\Notifications\Tracking;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

/**
 * Student Absent Notification
 * 
 * Notification sent when a student is marked absent.
 * 
 * @package App\Notifications\Tracking
 */
class StudentAbsentNotification extends Notification
{
    use Queueable;

    /**
     * @var string
     */
    protected $studentName;

    /**
     * @var string
     */
    protected $date;

    /**
     * @var string
     */
    protected $url;

    /**
     * Create a new notification instance.
     *
     * @param string $studentName
     * @param string $date
     * @param string $url
     */
    public function __construct(string $studentName, string $date, string $url = '/student/attendance')
    {
        $this->studentName = $studentName;
        $this->date = $date;
        $this->url = $url;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param object $notifiable
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification for database storage.
     *
     * @param object $notifiable
     * @return array<string, mixed>
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => 'Attendance Alert 🚨',
            'message' => "{$this->studentName} was marked ABSENT on {$this->date}.",
            'url' => $this->url,
            'icon' => 'fas fa-user-times text-red-500',
        ];
    }
}