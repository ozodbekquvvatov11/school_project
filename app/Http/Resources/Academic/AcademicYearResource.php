<?php

namespace App\Http\Resources\Academic;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Academic Year Resource
 * 
 * Transforms academic year data into a consistent JSON structure
 * for API responses.
 * 
 * @package App\Http\Resources\Academic
 */
class AcademicYearResource extends JsonResource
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
            'year_name' => $this->name,
            'period' => [
                'start' => $this->start_date,
                'end' => $this->end_date,
            ],
            'status' => [
                'is_current' => (bool) $this->is_current,
                'is_active' => (bool) $this->is_active,
            ],
            'description' => $this->description,
            'created_human' => $this->created_at->diffForHumans(),
        ];
    }
}