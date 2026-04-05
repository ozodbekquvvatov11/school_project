<?php

namespace App\Http\Resources\Student;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Student Document Resource
 * 
 * Transforms student document data into a consistent JSON structure
 * for API responses.
 * 
 * @package App\Http\Resources\Student
 */
class StudentDocumentResource extends JsonResource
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
            'title' => $this->title,
            'file_name' => $this->file_name,
            'file_type' => $this->file_type,
            'file_size' => $this->file_size,
            'url' => $this->download_url,
            'uploaded_at' => $this->created_at?->format('Y-m-d H:i'),
        ];
    }
}