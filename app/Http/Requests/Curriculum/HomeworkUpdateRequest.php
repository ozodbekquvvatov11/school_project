<?php

namespace App\Http\Requests\Curriculum;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Homework Update Request
 * 
 * Validates requests for updating homework assignments.
 * All fields are optional for partial updates.
 * 
 * @package App\Http\Requests\Curriculum
 */
class HomeworkUpdateRequest extends FormRequest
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
            'school_class_id' => 'nullable|exists:school_classes,id',
            'section_id' => 'nullable|exists:sections,id',
            'subject_id' => 'nullable|exists:subjects,id',
            'teacher_id' => 'nullable|exists:teachers,id',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date|after:today',
            'max_points' => 'nullable|integer|min:0',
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
            'school_class_id.exists' => 'The selected class does not exist.',
            'section_id.exists' => 'The selected section does not exist.',
            'subject_id.exists' => 'The selected subject does not exist.',
            'teacher_id.exists' => 'The selected teacher does not exist.',
            'due_date.after' => 'The due date must be after today.',
            'max_points.min' => 'Max points cannot be negative.',
        ];
    }
}