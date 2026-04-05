<?php

namespace App\Http\Resources\Exam;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ExamScoreResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        // Load relationships
        $this->loadMissing(['exam.schoolClass', 'student.user']);
        
        return [
            'id' => $this->id,
            'exam_id' => $this->exam_id,
            'exam_title' => $this->exam ? $this->exam->name : null,
            'student_id' => $this->student_id,
            'student_name' => $this->getStudentName(),
            'class_name' => $this->getClassName(),
            'total_marks' => $this->exam ? $this->exam->total_marks : 100,
            'obtained_marks' => (float) $this->score,
            'percentage' => $this->calculatePercentage(),
            'grade' => $this->calculateGrade(),
            'teacher_remarks' => $this->teacher_remarks,
            'graded_by' => $this->graded_by,
            'created_at' => $this->created_at?->format('Y-m-d H:i'),
        ];
    }

    private function getStudentName(): string
    {
        if (!$this->relationLoaded('student') || !$this->student) {
            return 'Student';
        }
        
        // Try to get name from user relationship
        if ($this->student->relationLoaded('user') && $this->student->user) {
            if ($this->student->user->full_name) {
                return $this->student->user->full_name;
            }
            if ($this->student->user->name) {
                return $this->student->user->name;
            }
        }
        
        // Try direct student fields
        if ($this->student->full_name) {
            return $this->student->full_name;
        }
        
        if ($this->student->name) {
            return $this->student->name;
        }
        
        return 'Student #' . $this->student_id;
    }

    private function getClassName(): ?string
    {
        if (!$this->relationLoaded('exam') || !$this->exam) {
            return null;
        }
        
        if ($this->exam->relationLoaded('schoolClass') && $this->exam->schoolClass) {
            return $this->exam->schoolClass->name ?? $this->exam->schoolClass->class_name;
        }
        
        return null;
    }

    private function calculatePercentage(): ?string
    {
        if (!$this->exam || $this->exam->total_marks == 0) {
            return null;
        }

        return round(($this->score / $this->exam->total_marks) * 100, 1) . '%';
    }

    private function calculateGrade(): string
    {
        if (!$this->exam || $this->exam->total_marks == 0) {
            return '-';
        }

        $percent = ($this->score / $this->exam->total_marks) * 100;

        return match (true) {
            $percent >= 90 => 'A+',
            $percent >= 80 => 'A',
            $percent >= 70 => 'B',
            $percent >= 60 => 'C',
            $percent >= 50 => 'D',
            default => 'F',
        };
    }
}