<?php

namespace App\Notifications\Student;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

/**
 * Student Document Uploaded Notification
 * 
 * Notification sent when a document is uploaded for a student.
 * 
 * @package App\Notifications\Student
 */
class StudentDocumentUploadedNotification extends Notification
{
    use Queueable;

    /**
     * @var string
     */
    protected $documentName;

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
     * @param string $documentName
     * @param string $studentName
     * @param string $url
     */
    public function __construct(string $documentName, string $studentName, string $url = '/student/documents')
    {
        $this->documentName = $documentName;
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
            'title' => 'New Document Uploaded 📁',
            'message' => "A new document '{$this->documentName}' has been added to {$this->studentName}'s profile.",
            'url' => $this->url,
            'icon' => 'fas fa-folder-open text-teal-500',
        ];
    }
}