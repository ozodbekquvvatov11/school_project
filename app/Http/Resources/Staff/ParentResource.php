<?php

namespace App\Http\Resources\Staff;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Parent Resource
 * 
 * Transforms parent data into a consistent JSON structure
 * for API responses.
 * 
 * @package App\Http\Resources\Staff
 */
class ParentResource extends JsonResource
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
            'full_name' => $this->user?->full_name ?? 'N/A',
            'email' => $this->user?->email ?? 'N/A',
            'phone' => $this->phone,
            'address' => $this->address,
            'occupation' => $this->occupation,
            'relationship' => $this->relationship,
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}