<?php

namespace App\Notifications\Curriculum;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

/**
 * Homework Submitted Notification
 * 
 * Notification sent to teachers when a student submits homework.
 * 
 * @package App\Notifications\Curriculum
 */
class HomeworkSubmittedNotification extends Notification
{
    use Queueable;

    /**
     * @var string
     */
    protected $studentName;

    /**
     * @var string
     */
    protected $homeworkTitle;

    /**
     * @var string
     */
    protected $url;

    /**
     * Create a new notification instance.
     *
     * @param string $studentName
     * @param string $homeworkTitle
     * @param string $url
     */
    public function __construct(string $studentName, string $homeworkTitle, string $url = '/teacher/homework/submissions')
    {
        $this->studentName = $studentName;
        $this->homeworkTitle = $homeworkTitle;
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
            'title' => 'Homework Submitted 📝',
            'message' => "{$this->studentName} has submitted their assignment for '{$this->homeworkTitle}'.",
            'url' => $this->url,
            'icon' => 'fas fa-file-upload text-emerald-500',
        ];
    }
}