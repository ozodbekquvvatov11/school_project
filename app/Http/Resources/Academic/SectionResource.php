<?php

namespace App\Http\Resources\Academic;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Staff\TeacherResource;

/**
 * Section Resource
 * 
 * Transforms section data into a consistent JSON structure
 * for API responses.
 * 
 * @package App\Http\Resources\Academic
 */
class SectionResource extends JsonResource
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
            'school_class_id' => $this->school_class_id,
            'capacity' => $this->capacity,
            'is_active' => (bool) $this->is_active,
            'school_class' => new SchoolClassResource($this->whenLoaded('schoolClass')),
            'teacher' => new TeacherResource($this->whenLoaded('teacher')),
            'created_at' => $this->created_at->toDateTimeString(),
        ];
    }
}