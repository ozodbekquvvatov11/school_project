<?php

namespace App\Http\Resources\Curriculum;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Academic\SchoolClassResource;
use App\Http\Resources\Academic\SectionResource;
use App\Http\Resources\Staff\TeacherResource;
use App\Http\Resources\Curriculum\SubjectResource;

/**
 * Class Subject Teacher Resource
 * 
 * Transforms class-subject-teacher allocation data into a consistent
 * JSON structure for API responses.
 * 
 * @package App\Http\Resources\Curriculum
 */
class ClassSubjectTeacherResource extends JsonResource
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
            'details' => [
                'class' => new SchoolClassResource($this->whenLoaded('schoolClass')),
                'section' => new SectionResource($this->whenLoaded('section')),
                'subject' => new SubjectResource($this->whenLoaded('subject')),
                'teacher' => new TeacherResource($this->whenLoaded('teacher')),
            ],
            'workload' => [
                'hours_per_week' => $this->teaching_hours_per_week,
                'is_primary' => $this->is_primary_teacher,
            ],
            'academic_year_id' => $this->academic_year_id,
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}