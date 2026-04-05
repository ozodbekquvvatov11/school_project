<?php

namespace App\Http\Requests\Exam;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Exam Update Request
 * 
 * Validates requests for updating exams.
 * Only administrators and teachers can update exams.
 * 
 * @package App\Http\Requests\Exam
 */
class ExamUpdateRequest extends FormRequest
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
            'name' => 'sometimes|string|max:255',
            'academic_year_id' => 'sometimes|exists:academic_years,id',
            'school_class_id' => 'sometimes|exists:school_classes,id',
            'subject_id' => 'sometimes|exists:subjects,id',
            'exam_date' => 'sometimes|date|after_or_equal:today',
            'start_time' => 'nullable|date_format:H:i',
            'total_marks' => 'sometimes|integer|min:1',
            'passing_marks' => 'sometimes|integer|min:1|lte:total_marks',
            'description' => 'nullable|string',
            'status' => ['sometimes', Rule::in(['scheduled', 'ongoing', 'completed', 'cancelled'])],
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
            'name.max' => 'The exam name cannot exceed 255 characters.',
            'school_class_id.exists' => 'The selected class does not exist.',
            'subject_id.exists' => 'The selected subject does not exist.',
            'exam_date.after_or_equal' => 'The exam date must be today or a future date.',
            'total_marks.min' => 'Total marks must be at least 1.',
            'passing_marks.min' => 'Passing marks must be at least 1.',
            'passing_marks.lte' => 'Passing marks cannot exceed total marks.',
            'status.in' => 'The status must be scheduled, ongoing, completed, or cancelled.',
        ];
    }
}