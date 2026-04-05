<?php

namespace App\Http\Resources\Tracking;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Attendance Resource
 * 
 * Transforms attendance data into a consistent JSON structure
 * for API responses.
 * 
 * @package App\Http\Resources\Tracking
 */
class AttendanceResource extends JsonResource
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
            'student_id' => $this->student_id,
            'student_name' => $this->student?->user?->full_name ?? 'Unknown',
            'date' => $this->date?->format('Y-m-d'),
            'status' => $this->status,
            'remarks' => $this->remarks,
            'recorded_by' => $this->recorder?->full_name ?? 'System',
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}