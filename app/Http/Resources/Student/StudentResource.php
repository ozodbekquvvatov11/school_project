<?php

namespace App\Http\Resources\Student;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Student Resource
 * 
 * Transforms student data into a consistent JSON structure
 * for API responses.
 * 
 * @package App\Http\Resources\Student
 */
class StudentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     * 
     * @param Request $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $classModel = $this->schoolClass ?? null;
        $sectionModel = $this->section ?? null;
        $parentModel = $this->parentModel ?? null;

        $className = 'N/A';
        if ($classModel) {
            $className = $classModel->name ?? $classModel->class_name ?? $classModel->title ?? 'Class Found But No Name';
        }

        $sectionName = 'N/A';
        if ($sectionModel) {
            $sectionName = $sectionModel->name ?? $sectionModel->section_name ?? 'Section Found But No Name';
        }

        return [
            'id' => $this->id,
            'full_name' => $this->user?->full_name,
            'email' => $this->user?->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'avatar' => $this->avatar,
            'gender' => $this->gender,
            'birth_date' => $this->birth_date?->format('Y-m-d'),
            'status' => $this->status,
            'school_class_id' => $this->school_class_id,
            'section_id' => $this->section_id,
            'class_info' => [
                'class' => $className,
                'section' => $sectionName,
            ],
            'parent_model' => $parentModel ? [
                'phone' => $parentModel->phone,
                'relation' => $parentModel->relationship ?? 'Guardian',
                'user' => $parentModel->user ? [
                    'full_name' => $parentModel->user->full_name,
                    'email' => $parentModel->user->email,
                ] : null,
            ] : null,
            'created_at' => $this->created_at?->format('Y-m-d'),
        ];
    }
}