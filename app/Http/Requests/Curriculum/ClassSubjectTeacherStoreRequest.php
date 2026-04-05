<?php

namespace App\Http\Requests\Curriculum;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class Subject Teacher Store Request
 * 
 * Validates requests for creating class-subject-teacher assignments.
 * Only administrators can create these assignments.
 * 
 * @package App\Http\Requests\Curriculum
 */
class ClassSubjectTeacherStoreRequest extends FormRequest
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
            'school_class_id' => 'nullable|exists:school_classes,id',
            'section_id' => 'nullable|exists:sections,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'academic_year_id' => 'nullable|exists:academic_years,id',
            'teaching_hours_per_week' => 'nullable|integer|min:0|max:40',
            'is_primary_teacher' => 'nullable|boolean',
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
            'subject_id.required' => 'Please select a subject.',
            'subject_id.exists' => 'The selected subject does not exist.',
            'teacher_id.required' => 'Please select a teacher.',
            'teacher_id.exists' => 'The selected teacher does not exist.',
            'school_class_id.exists' => 'The selected class does not exist.',
            'section_id.exists' => 'The selected section does not exist.',
            'academic_year_id.exists' => 'The selected academic year does not exist.',
            'teaching_hours_per_week.integer' => 'Teaching hours must be a number.',
            'teaching_hours_per_week.min' => 'Teaching hours cannot be negative.',
            'teaching_hours_per_week.max' => 'Teaching hours cannot exceed 40 per week.',
        ];
    }
}