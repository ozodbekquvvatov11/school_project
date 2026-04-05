<?php

namespace App\Http\Resources\Staff;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Teacher Resource
 * 
 * Transforms teacher data into a consistent JSON structure
 * for API responses.
 * 
 * @package App\Http\Resources\Staff
 */
class TeacherResource extends JsonResource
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
            'full_name' => $this->user?->full_name ?? '',
            'email' => $this->user?->email ?? '',
            'phone' => $this->phone,
            'status' => $this->status,
            'qualification' => $this->qualification,
            'joining_date' => $this->joining_date?->format('Y-m-d'),
            'subjects' => $this->subjects,
            'classes' => $this->classes_taught,
        ];
    }
}