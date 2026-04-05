<?php

namespace App\Services\Student;

use App\Models\Student;
use App\Models\StudentDocument;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Notification;
use App\Notifications\Student\StudentDocumentUploadedNotification;

/**
 * Student Document Service
 * 
 * Handles business logic for student document operations including:
 * - Listing documents for a student
 * - Uploading documents with metadata
 * - Deleting documents
 * - Notifying students and parents about document uploads
 * 
 * @package App\Services\Student
 */
class StudentDocumentService
{
    /**
     * Get all documents for a specific student.
     *
     * @param int $studentId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function listByStudent(int $studentId)
    {
        return StudentDocument::where('student_id', $studentId)
            ->latest()
            ->get();
    }

    /**
     * Upload a document for a student.
     *
     * @param array $data
     * @param UploadedFile $file
     * @return StudentDocument
     */
    public function upload(array $data, UploadedFile $file): StudentDocument
    {
        $path = $file->store('student-documents', 'public');

        $document = StudentDocument::create([
            'student_id' => $data['student_id'],
            'title' => $data['title'],
            'file_path' => $path,
            'file_name' => $file->getClientOriginalName(),
            'file_type' => $file->extension(),
            'file_size' => $this->formatSize($file->getSize()),
        ]);

        $this->notifyDocumentUploaded($document);

        return $document;
    }

    /**
     * Delete a student document.
     *
     * @param StudentDocument $document
     * @return void
     */
    public function delete(StudentDocument $document): void
    {
        $document->delete();
    }

    /**
     * Format file size from bytes to human-readable format.
     *
     * @param int $bytes
     * @return string
     */
    private function formatSize(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        }

        return number_format($bytes / 1024, 2) . ' KB';
    }

    /**
     * Notify student and parents about document upload.
     *
     * @param StudentDocument $document
     * @return void
     */
    private function notifyDocumentUploaded(StudentDocument $document): void
    {
        $student = Student::with(['user', 'parentModel.user'])->find($document->student_id);

        if (!$student) {
            return;
        }

        $studentName = $student->user?->full_name ?? $student->user?->name ?? 'your child';
        $usersToNotify = collect();

        if ($student->user) {
            $usersToNotify->push($student->user);
        }

        if ($student->parentModel?->user) {
            $usersToNotify->push($student->parentModel->user);
        }

        $usersToNotify = $usersToNotify->unique('id');

        if ($usersToNotify->isNotEmpty()) {
            Notification::send(
                $usersToNotify,
                new StudentDocumentUploadedNotification($document->title, $studentName)
            );
        }
    }
}