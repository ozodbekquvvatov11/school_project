<?php

namespace App\Http\Resources\Exam;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Grading Scheme Resource
 * 
 * Transforms grading scheme data into a consistent JSON structure
 * for API responses, including associated grading ranges.
 * 
 * @package App\Http\Resources\Exam
 */
class GradingSchemeResource extends JsonResource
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
            'description' => $this->description,
            'is_active' => (bool) $this->is_active,
            'ranges' => GradingRangeResource::collection($this->whenLoaded('ranges')),
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}