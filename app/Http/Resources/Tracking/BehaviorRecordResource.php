<?php

namespace App\Http\Resources\Tracking;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Behavior Record Resource
 * 
 * Transforms behavior record data into a consistent JSON structure
 * for API responses.
 * 
 * @package App\Http\Resources\Tracking
 */
class BehaviorRecordResource extends JsonResource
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
            'full_name' => $this->student?->user?->full_name ?? 'Unknown',
            'student_id' => $this->student_id,
            'type' => ucfirst($this->type),
            'category' => ucfirst($this->category),
            'points' => $this->points,
            'description' => $this->description,
            'date' => $this->record_date?->format('Y-m-d'),
            'reported_by' => $this->staff?->full_name ?? 'System',
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}