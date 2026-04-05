<?php

namespace App\Http\Requests\Academic;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Timetable;

class TimetableStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'academic_year_id' => 'nullable|exists:academic_years,id',
            'section_id' => 'required|exists:sections,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'day_of_week' => 'required|integer|between:1,7',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'room_number' => 'nullable|string|max:50',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $teacherId = $this->input('teacher_id');
            $dayOfWeek = $this->input('day_of_week');
            $startTime = $this->input('start_time');
            $academicYearId = $this->input('academic_year_id');
            $sectionId = $this->input('section_id');
            
            // Check if teacher is already scheduled at this time
            if ($teacherId && $dayOfWeek && $startTime && $academicYearId) {
                $existing = Timetable::where('teacher_id', $teacherId)
                    ->where('day_of_week', $dayOfWeek)
                    ->where('start_time', $startTime)
                    ->where('academic_year_id', $academicYearId)
                    ->exists();
                
                if ($existing) {
                    $validator->errors()->add('teacher_id', 'This teacher is already scheduled for another class at the same time. Please choose a different time slot or teacher.');
                }
            }
            
            // Check if section is already scheduled at this time
            if ($sectionId && $dayOfWeek && $startTime && $academicYearId) {
                $existing = Timetable::where('section_id', $sectionId)
                    ->where('day_of_week', $dayOfWeek)
                    ->where('start_time', $startTime)
                    ->where('academic_year_id', $academicYearId)
                    ->exists();
                
                if ($existing) {
                    $validator->errors()->add('section_id', 'This section already has a class scheduled at this time. Please choose a different time slot.');
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'section_id.required' => 'Please select a section.',
            'section_id.exists' => 'The selected section does not exist.',
            'subject_id.required' => 'Please select a subject.',
            'subject_id.exists' => 'The selected subject does not exist.',
            'teacher_id.required' => 'Please select a teacher.',
            'teacher_id.exists' => 'The selected teacher does not exist.',
            'day_of_week.required' => 'Please select a day of the week.',
            'day_of_week.between' => 'The day of the week must be between 1 and 7.',
            'start_time.required' => 'The start time is required.',
            'start_time.date_format' => 'The start time must be in H:i format (e.g., 09:00).',
            'end_time.required' => 'The end time is required.',
            'end_time.date_format' => 'The end time must be in H:i format (e.g., 10:30).',
            'end_time.after' => 'The end time must be after the start time.',
            'room_number.max' => 'The room number cannot exceed 50 characters.',
        ];
    }
}