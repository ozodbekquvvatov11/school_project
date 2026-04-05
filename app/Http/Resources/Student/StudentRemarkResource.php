<?php

namespace App\Http\Resources\Student;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Student Remark Resource
 * 
 * Transforms student remark data into a consistent JSON structure
 * for API responses.
 * 
 * @package App\Http\Resources\Student
 */
class StudentRemarkResource extends JsonResource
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
            'remark' => $this->remark,
            'category' => ucfirst($this->category),
            'is_private' => $this->is_private,
            'author' => $this->teacher ? $this->teacher->user?->full_name : 'System/Admin',
            'created_at' => $this->created_at?->format('Y-m-d H:i'),
        ];
    }
}