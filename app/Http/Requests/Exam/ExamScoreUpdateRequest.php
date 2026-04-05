<?php

namespace App\Http\Requests\Exam;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Exam Score Update Request
 * 
 * Validates requests for updating exam scores.
 * Only teachers can update exam scores.
 * 
 * @package App\Http\Requests\Exam
 */
class ExamScoreUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * 
     * @return bool
     */
    public function authorize(): bool
    {
        return $this->user()->role_id === 2;
    }

    /**
     * Get the validation rules that apply to the request.
     * 
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'obtained_marks' => 'required|numeric|min:0',
            'remarks' => 'nullable|string|max:500',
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
            'obtained_marks.required' => 'The obtained marks are required.',
            'obtained_marks.numeric' => 'Obtained marks must be a number.',
            'obtained_marks.min' => 'Obtained marks cannot be negative.',
            'remarks.max' => 'Remarks cannot exceed 500 characters.',
        ];
    }
}