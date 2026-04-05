<?php

namespace App\Notifications\Communication;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

/**
 * New Announcement Notification
 * 
 * Notification sent to users when a new announcement is posted.
 * 
 * @package App\Notifications\Communication
 */
class NewAnnouncementNotification extends Notification
{
    use Queueable;

    /**
     * @var string
     */
    protected $title;

    /**
     * @var string
     */
    protected $url;

    /**
     * Create a new notification instance.
     *
     * @param string $title
     * @param string $url
     */
    public function __construct(string $title, string $url = '/dashboard')
    {
        $this->title = $title;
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
            'title' => 'New Announcement 📢',
            'message' => "A new announcement has been posted: {$this->title}",
            'url' => $this->url,
            'icon' => 'fas fa-bullhorn text-amber-500',
        ];
    }
}