<?php

namespace App\Notifications\Curriculum;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

/**
 * Homework Graded Notification
 * 
 * Notification sent to students when their homework is graded.
 * 
 * @package App\Notifications\Curriculum
 */
class HomeworkGradedNotification extends Notification
{
    use Queueable;

    /**
     * @var string
     */
    protected $homeworkTitle;

    /**
     * @var string
     */
    protected $subjectName;

    /**
     * @var mixed
     */
    protected $grade;

    /**
     * @var string
     */
    protected $url;

    /**
     * Create a new notification instance.
     *
     * @param string $homeworkTitle
     * @param string $subjectName
     * @param mixed $grade
     * @param string $url
     */
    public function __construct(string $homeworkTitle, string $subjectName, $grade, string $url = '/student/homework/results')
    {
        $this->homeworkTitle = $homeworkTitle;
        $this->subjectName = $subjectName;
        $this->grade = $grade;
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
            'title' => 'Homework Graded 💯',
            'message' => "Your submission for {$this->subjectName}: '{$this->homeworkTitle}' has been graded. Score: {$this->grade}.",
            'url' => $this->url,
            'icon' => 'fas fa-star text-yellow-500',
        ];
    }
}