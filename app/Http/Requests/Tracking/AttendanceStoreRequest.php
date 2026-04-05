<?php

namespace App\Http\Requests\Tracking;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Attendance Store Request
 * 
 * Validates requests for recording attendance.
 * Only administrators and teachers can record attendance.
 * 
 * @package App\Http\Requests\Tracking
 */
class AttendanceStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * 
     * @return bool
     */
    public function authorize(): bool
    {
        return in_array((int)$this->user()->role_id, [1, 2]);
    }

    /**
     * Get the validation rules that apply to the request.
     * 
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'student_id' => 'required|exists:students,id',
            'date' => [
                'required',
                'date',
                Rule::unique('attendances')->where(function ($query) {
                    return $query->where('student_id', $this->student_id);
                })
            ],
            'status' => 'required|in:present,absent,late,half_day',
            'remarks' => 'nullable|string|max:255',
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
            'student_id.required' => 'The student ID is required.',
            'student_id.exists' => 'The selected student does not exist.',
            'date.required' => 'The attendance date is required.',
            'date.date' => 'Please provide a valid date.',
            'date.unique' => 'Attendance for this student on this date has already been recorded.',
            'status.required' => 'Please select an attendance status.',
            'status.in' => 'The status must be present, absent, late, or half_day.',
            'remarks.max' => 'Remarks cannot exceed 255 characters.',
        ];
    }
}