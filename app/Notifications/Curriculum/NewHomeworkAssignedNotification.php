<?php

namespace App\Notifications\Curriculum;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

/**
 * New Homework Assigned Notification
 * 
 * Notification sent to students when new homework is assigned.
 * 
 * @package App\Notifications\Curriculum
 */
class NewHomeworkAssignedNotification extends Notification
{
    use Queueable;

    /**
     * @var string
     */
    protected $title;

    /**
     * @var string
     */
    protected $subject;

    /**
     * @var string
     */
    protected $dueDate;

    /**
     * @var string
     */
    protected $url;

    /**
     * Create a new notification instance.
     *
     * @param string $title
     * @param string $subject
     * @param string $dueDate
     * @param string $url
     */
    public function __construct(string $title, string $subject, string $dueDate, string $url = '/student/homework')
    {
        $this->title = $title;
        $this->subject = $subject;
        $this->dueDate = $dueDate;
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
            'title' => 'New Homework Assigned 📚',
            'message' => "{$this->subject}: '{$this->title}'. Due on {$this->dueDate}.",
            'url' => $this->url,
            'icon' => 'fas fa-book-open text-purple-500',
        ];
    }
}