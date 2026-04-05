<?php

namespace App\Notifications\Tracking;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

/**
 * Behavior Demerit Issued Notification
 * 
 * Notification sent when a demerit is issued to a student.
 * 
 * @package App\Notifications\Tracking
 */
class BehaviorDemeritIssuedNotification extends Notification
{
    use Queueable;

    /**
     * @var string
     */
    protected $studentName;

    /**
     * @var int
     */
    protected $points;

    /**
     * @var string
     */
    protected $category;

    /**
     * @var string
     */
    protected $url;

    /**
     * Create a new notification instance.
     *
     * @param string $studentName
     * @param int $points
     * @param string $category
     * @param string $url
     */
    public function __construct(string $studentName, int $points, string $category, string $url = '/student/behavior')
    {
        $this->studentName = $studentName;
        $this->points = $points;
        $this->category = $category;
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
            'title' => 'Demerit Issued ⚠️',
            'message' => "{$this->studentName} received {$this->points} points for {$this->category}.",
            'url' => $this->url,
            'icon' => 'fas fa-exclamation-triangle text-red-500',
        ];
    }
}