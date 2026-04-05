<?php

namespace App\Http\Resources\Exam;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Grading Range Resource
 * 
 * Transforms grading range data into a consistent JSON structure
 * for API responses.
 * 
 * @package App\Http\Resources\Exam
 */
class GradingRangeResource extends JsonResource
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
            'scheme_name' => $this->whenLoaded('gradingScheme', fn() => $this->gradingScheme->name),
            'grade_name' => $this->grade_name,
            'min_percentage' => $this->min_percentage,
            'max_percentage' => $this->max_percentage,
            'grade_points' => $this->grade_points,
            'remarks' => $this->remarks,
        ];
    }
}