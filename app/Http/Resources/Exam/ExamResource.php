<?php

namespace App\Http\Resources\Exam;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Curriculum\SubjectResource;
use App\Http\Resources\Academic\SchoolClassResource;

/**
 * Exam Resource
 * 
 * Transforms exam data into a consistent JSON structure
 * for API responses.
 * 
 * @package App\Http\Resources\Exam
 */
class ExamResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     * 
     * @param Request $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'date' => $this->exam_date?->format('Y-m-d'),
            'start_time' => $this->start_time ? $this->start_time->format('H:i') : null,
            'total_marks' => $this->total_marks,
            'passing_marks' => $this->passing_marks,
            'status' => $this->status,
            'description' => $this->description,
            'class' => new SchoolClassResource($this->whenLoaded('schoolClass')),
            'subject' => new SubjectResource($this->whenLoaded('subject')),
            'academic_year' => $this->whenLoaded('academicYear', fn() => $this->academicYear->name),
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}