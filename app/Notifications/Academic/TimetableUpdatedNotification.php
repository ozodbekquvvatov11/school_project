<?php

namespace App\Notifications\Academic;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

/**
 * Timetable Updated Notification
 * 
 * Notification sent to students when their class timetable is updated.
 * 
 * @package App\Notifications\Academic
 */
class TimetableUpdatedNotification extends Notification
{
    use Queueable;

    /**
     * @var string
     */
    protected $className;

    /**
     * @var string
     */
    protected $day;

    /**
     * @var string
     */
    protected $url;

    /**
     * Create a new notification instance.
     *
     * @param string $className e.g., "Grade 10 - Section A"
     * @param string $day e.g., "Monday"
     * @param string $url The link where the user can view the timetable
     */
    public function __construct(string $className, string $day, string $url = '/student/timetable')
    {
        $this->className = $className;
        $this->day = $day;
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
            'title' => 'Timetable Updated 🕒',
            'message' => "The class schedule for {$this->className} on {$this->day} has been updated.",
            'url' => $this->url,
            'icon' => 'fas fa-clock text-blue-500',
        ];
    }
}