<?php

namespace App\Http\Requests\Curriculum;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class Subject Teacher Update Request
 * 
 * Validates requests for updating class-subject-teacher assignments.
 * Only administrators can update these assignments.
 * 
 * @package App\Http\Requests\Curriculum
 */
class ClassSubjectTeacherUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * 
     * @return bool
     */
    public function authorize(): bool
    {
        return $this->user()->role_id === 1;
    }

    /**
     * Get the validation rules that apply to the request.
     * 
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'teacher_id' => 'sometimes|exists:teachers,id',
            'teaching_hours_per_week' => 'sometimes|integer|min:0|max:40',
            'is_primary_teacher' => 'sometimes|boolean',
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
            'teacher_id.exists' => 'The selected teacher does not exist.',
            'teaching_hours_per_week.integer' => 'Teaching hours must be a number.',
            'teaching_hours_per_week.min' => 'Teaching hours cannot be negative.',
            'teaching_hours_per_week.max' => 'Teaching hours cannot exceed 40 per week.',
        ];
    }
}