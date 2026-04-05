<?php

namespace App\Notifications\Exam;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

/**
 * Exam Scheduled Notification
 * 
 * Notification sent to students when an exam is scheduled.
 * 
 * @package App\Notifications\Exam
 */
class ExamScheduledNotification extends Notification
{
    use Queueable;

    /**
     * @var string
     */
    protected $examTitle;

    /**
     * @var string
     */
    protected $examDate;

    /**
     * @var string
     */
    protected $url;

    /**
     * Create a new notification instance.
     *
     * @param string $examTitle
     * @param string $examDate
     * @param string $url
     */
    public function __construct(string $examTitle, string $examDate, string $url = '/student/exams')
    {
        $this->examTitle = $examTitle;
        $this->examDate = $examDate;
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
            'title' => 'Exam Scheduled 📅',
            'message' => "The '{$this->examTitle}' exam is scheduled for {$this->examDate}.",
            'url' => $this->url,
            'icon' => 'fas fa-calendar-alt text-blue-500',
        ];
    }
}