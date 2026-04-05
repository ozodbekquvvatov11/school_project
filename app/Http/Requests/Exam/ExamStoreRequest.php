<?php

namespace App\Http\Requests\Exam;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Exam Store Request
 * 
 * Validates requests for creating exams.
 * Only administrators and teachers can create exams.
 * 
 * @package App\Http\Requests\Exam
 */
class ExamStoreRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'academic_year_id' => 'nullable|exists:academic_years,id',
            'school_class_id' => 'required|exists:school_classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'exam_date' => 'required|date|after_or_equal:today',
            'start_time' => 'nullable|date_format:H:i',
            'total_marks' => 'required|integer|min:1',
            'passing_marks' => 'required|integer|min:1|lte:total_marks',
            'description' => 'nullable|string',
            'status' => ['required', Rule::in(['scheduled', 'ongoing', 'completed', 'cancelled'])],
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
            'name.required' => 'The exam name is required.',
            'school_class_id.required' => 'Please select a class for this exam.',
            'school_class_id.exists' => 'The selected class does not exist.',
            'subject_id.required' => 'Please select a subject for this exam.',
            'subject_id.exists' => 'The selected subject does not exist.',
            'exam_date.required' => 'The exam date is required.',
            'exam_date.after_or_equal' => 'The exam date must be today or a future date.',
            'total_marks.required' => 'The total marks are required.',
            'total_marks.min' => 'Total marks must be at least 1.',
            'passing_marks.required' => 'The passing marks are required.',
            'passing_marks.min' => 'Passing marks must be at least 1.',
            'passing_marks.lte' => 'Passing marks cannot exceed total marks.',
            'status.required' => 'Please select the exam status.',
            'status.in' => 'The status must be scheduled, ongoing, completed, or cancelled.',
        ];
    }
}