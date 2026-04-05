<?php

namespace App\Http\Requests\Curriculum;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Homework Store Request
 * 
 * Validates requests for creating homework assignments.
 * Only administrators and teachers can create homework.
 * 
 * @package App\Http\Requests\Curriculum
 */
class HomeworkStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * 
     * @return bool
     */
    public function authorize(): bool
    {
        return in_array($this->user()->role_id, [1, 2]);
    }

    /**
     * Get the validation rules that apply to the request.
     * 
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'school_class_id' => 'required|exists:school_classes,id',
            'section_id' => 'nullable|exists:sections,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'due_date' => 'required|date|after:today',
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
            'school_class_id.required' => 'Please select a class.',
            'school_class_id.exists' => 'The selected class does not exist.',
            'subject_id.required' => 'Please select a subject.',
            'subject_id.exists' => 'The selected subject does not exist.',
            'teacher_id.required' => 'Please select a teacher.',
            'teacher_id.exists' => 'The selected teacher does not exist.',
            'title.required' => 'The homework title is required.',
            'description.required' => 'The homework description is required.',
            'due_date.required' => 'The due date is required.',
            'due_date.date' => 'Please provide a valid due date.',
            'due_date.after' => 'The due date must be after today.',
            'max_points.integer' => 'Max points must be a number.',
            'max_points.min' => 'Max points cannot be negative.',
        ];
    }
}