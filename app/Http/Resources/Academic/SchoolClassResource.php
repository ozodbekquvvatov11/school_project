<?php

namespace App\Http\Resources\Academic;

use Illuminate\Http\Request;
use App\Http\Resources\Staff\TeacherResource;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * School Class Resource
 * 
 * Transforms school class data into a consistent JSON structure
 * for API responses.
 * 
 * @package App\Http\Resources\Academic
 */
class SchoolClassResource extends JsonResource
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
            'class_name' => $this->name,
            'slug' => $this->slug,
            'academic_year_id' => $this->academic_year_id,
            'academic_year' => $this->whenLoaded('academicYear'),
            'homeroom_teacher' => new TeacherResource($this->whenLoaded('homeroomTeacher')),
            'sections' => $this->whenLoaded('sections'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}