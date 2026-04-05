<?php

namespace App\Http\Requests\Academic;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Timetable Update Request
 * 
 * Validates requests for updating timetable entries.
 * All fields are optional for partial updates.
 * 
 * @package App\Http\Requests\Academic
 */
class TimetableUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * 
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     * 
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'subject_id' => 'sometimes|exists:subjects,id',
            'teacher_id' => 'sometimes|exists:teachers,id',
            'day_of_week' => 'sometimes|integer|between:1,7',
            'start_time' => 'sometimes|date_format:H:i',
            'end_time' => 'sometimes|date_format:H:i|after:start_time',
            'room_number' => 'nullable|string|max:50',
        ];
    }

    /**
     * Get custom error messages for validation rules.
     * 
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'subject_id.exists' => 'The selected subject does not exist.',
            'teacher_id.exists' => 'The selected teacher does not exist.',
            'day_of_week.integer' => 'The day of the week must be a number.',
            'day_of_week.between' => 'The day of the week must be between 1 and 7.',
            'start_time.date_format' => 'The start time must be in H:i format (e.g., 09:00).',
            'end_time.date_format' => 'The end time must be in H:i format (e.g., 10:30).',
            'end_time.after' => 'The end time must be after the start time.',
            'room_number.max' => 'The room number cannot exceed 50 characters.',
        ];
    }
}