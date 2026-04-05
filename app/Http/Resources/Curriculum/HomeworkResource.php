<?php

namespace App\Http\Resources\Curriculum;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Academic\SchoolClassResource;
use App\Http\Resources\Academic\SectionResource;
use App\Http\Resources\Staff\TeacherResource;

/**
 * Homework Resource
 * 
 * Transforms homework data into a consistent JSON structure
 * for API responses.
 * 
 * @package App\Http\Resources\Curriculum
 */
class HomeworkResource extends JsonResource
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
            'title' => $this->title,
            'description' => $this->description,
            'due_date' => $this->due_date,
            'status' => $this->status,
            'attachment_url' => $this->attachment_path ? asset('storage/' . $this->attachment_path) : null,
            'subject' => new SubjectResource($this->whenLoaded('subject')),
            'class' => new SchoolClassResource($this->whenLoaded('schoolClass')),
            'section' => new SectionResource($this->whenLoaded('section')),
            'teacher' => new TeacherResource($this->whenLoaded('teacher')),
            'is_overdue' => now()->gt($this->due_date) && $this->status !== 'archived',
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}