<?php

namespace App\Http\Requests\Exam;

use Illuminate\Foundation\Http\FormRequest;

class ExamScoreBulkUploadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'scores' => 'required|array|min:1',
            'scores.*.student_id' => 'required|exists:students,id',
            'scores.*.obtained_marks' => 'required|numeric|min:0',
            'scores.*.remarks' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'scores.required' => 'Scores data is required',
            'scores.array' => 'Scores must be an array',
            'scores.min' => 'At least one score is required',
            'scores.*.student_id.required' => 'Student ID is required for each score',
            'scores.*.student_id.exists' => 'Student not found',
            'scores.*.obtained_marks.required' => 'Marks are required for each score',
            'scores.*.obtained_marks.numeric' => 'Marks must be a number',
            'scores.*.obtained_marks.min' => 'Marks cannot be negative',
        ];
    }
}