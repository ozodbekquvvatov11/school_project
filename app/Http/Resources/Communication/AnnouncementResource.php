<?php

namespace App\Http\Resources\Communication;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Auth\UserResource;
use App\Http\Resources\Academic\SchoolClassResource;

/**
 * Announcement Resource
 * 
 * Transforms announcement data into a consistent JSON structure
 * for API responses.
 * 
 * @package App\Http\Resources\Communication
 */
class AnnouncementResource extends JsonResource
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
            'content' => $this->content,
            'audience' => $this->target_audience,
            'is_published' => (bool) $this->is_published,
            'author' => new UserResource($this->whenLoaded('user')),
            'target_class' => new SchoolClassResource($this->whenLoaded('schoolClass')),
            'dates' => [
                'posted_at' => $this->created_at?->toDateTimeString(),
                'posted_human' => $this->created_at?->diffForHumans(),
                'expires_at' => $this->expires_at,
            ],
        ];
    }
}