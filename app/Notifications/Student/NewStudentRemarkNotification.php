<?php

namespace App\Notifications\Student;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

/**
 * New Student Remark Notification
 * 
 * Notification sent to students when a new remark is added.
 * 
 * @package App\Notifications\Student
 */
class NewStudentRemarkNotification extends Notification
{
    use Queueable;

    /**
     * @var string
     */
    protected $remarkPreview;

    /**
     * @var string
     */
    protected $studentName;

    /**
     * @var string
     */
    protected $url;

    /**
     * Create a new notification instance.
     *
     * @param string $remarkPreview
     * @param string $studentName
     * @param string $url
     */
    public function __construct(string $remarkPreview, string $studentName, string $url = '/student/remarks')
    {
        $this->remarkPreview = $remarkPreview;
        $this->studentName = $studentName;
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
            'title' => 'New Teacher Remark 💬',
            'message' => "New feedback for {$this->studentName}: \"{$this->remarkPreview}...\"",
            'url' => $this->url,
            'icon' => 'fas fa-comment-dots text-indigo-500',
        ];
    }
}