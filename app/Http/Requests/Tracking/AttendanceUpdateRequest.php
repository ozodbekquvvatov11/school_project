<?php

namespace App\Http\Requests\Tracking;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Attendance Update Request
 * 
 * Validates requests for updating attendance records.
 * Only administrators and teachers can update attendance.
 * 
 * @package App\Http\Requests\Tracking
 */
class AttendanceUpdateRequest extends FormRequest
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
            'status' => 'sometimes|in:present,absent,late,half_day',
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
            'status.in' => 'The status must be present, absent, late, or half_day.',
            'remarks.max' => 'Remarks cannot exceed 255 characters.',
        ];
    }
}