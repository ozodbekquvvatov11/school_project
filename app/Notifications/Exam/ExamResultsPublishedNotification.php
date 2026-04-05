<?php

namespace App\Notifications\Exam;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

/**
 * Exam Results Published Notification
 * 
 * Notification sent to students when exam results are published.
 * 
 * @package App\Notifications\Exam
 */
class ExamResultsPublishedNotification extends Notification
{
    use Queueable;

    /**
     * @var string
     */
    protected $examTitle;

    /**
     * @var string
     */
    protected $url;

    /**
     * Create a new notification instance.
     *
     * @param string $examTitle
     * @param string $url
     */
    public function __construct(string $examTitle, string $url = '/student/exams/results')
    {
        $this->examTitle = $examTitle;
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
            'title' => 'Exam Results Published 📊',
            'message' => "The results for the '{$this->examTitle}' exam are now available to view.",
            'url' => $this->url,
            'icon' => 'fas fa-chart-bar text-emerald-500',
        ];
    }
}