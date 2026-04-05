<?php

namespace App\Http\Resources\Academic;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Curriculum\SubjectResource;
use App\Http\Resources\Staff\TeacherResource;
use Carbon\Carbon;

/**
 * Timetable Resource
 * 
 * Transforms timetable data into a consistent JSON structure
 * for API responses.
 * 
 * @package App\Http\Resources\Academic
 */
class TimetableResource extends JsonResource
{
    /**
     * Day mapping for human-readable names
     * 
     * @var array
     */
    protected array $days = [
        1 => 'Monday',
        2 => 'Tuesday',
        3 => 'Wednesday',
        4 => 'Thursday',
        5 => 'Friday',
        6 => 'Saturday',
        7 => 'Sunday',
    ];

    /**
     * Transform the resource into an array.
     * 
     * @param Request $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $duration = $this->calculateDuration();

        return [
            'id' => $this->id,
            'day_of_week' => $this->day_of_week,
            'day' => [
                'index' => $this->day_of_week,
                'name' => $this->days[$this->day_of_week] ?? 'Unknown',
            ],
            'time_slot' => [
                'start' => $this->start_time,
                'end' => $this->end_time,
                'duration' => $duration,
            ],
            'room_number' => $this->room_number,
            'subject' => new SubjectResource($this->whenLoaded('subject')),
            'teacher' => new TeacherResource($this->whenLoaded('teacher')),
            'section' => $this->whenLoaded('section', function () {
                $section = $this->resource->section;
                return [
                    'id' => $section->id,
                    'name' => $section->name,
                    'schoolClass' => $section->schoolClass ? [
                        'id' => $section->schoolClass->id,
                        'name' => $section->schoolClass->name,
                    ] : null,
                ];
            }),
            'section_id' => $this->section_id,
        ];
    }

    /**
     * Calculate the duration between start and end times.
     * 
     * @return string
     */
    protected function calculateDuration(): string
    {
        if (!$this->start_time || !$this->end_time) {
            return 'N/A';
        }

        try {
            return Carbon::parse($this->start_time)
                ->diffInMinutes($this->end_time) . ' mins';
        } catch (\Exception $e) {
            return 'Invalid time format';
        }
    }
}