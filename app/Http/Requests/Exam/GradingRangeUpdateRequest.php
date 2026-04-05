<?php

namespace App\Http\Requests\Exam;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Grading Range Update Request
 * 
 * Validates requests for updating grading ranges.
 * Only administrators can update grading ranges.
 * 
 * @package App\Http\Requests\Exam
 */
class GradingRangeUpdateRequest extends FormRequest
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
            'grade_name' => 'sometimes|string|max:50',
            'min_percentage' => 'sometimes|numeric|min:0|max:100',
            'max_percentage' => 'sometimes|numeric|min:0|max:100',
            'grade_points' => 'nullable|numeric|min:0|max:10',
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
            'grade_name.max' => 'The grade name cannot exceed 50 characters.',
            'min_percentage.numeric' => 'The minimum percentage must be a number.',
            'min_percentage.min' => 'The minimum percentage cannot be less than 0.',
            'min_percentage.max' => 'The minimum percentage cannot exceed 100.',
            'max_percentage.numeric' => 'The maximum percentage must be a number.',
            'max_percentage.min' => 'The maximum percentage cannot be less than 0.',
            'max_percentage.max' => 'The maximum percentage cannot exceed 100.',
            'grade_points.numeric' => 'Grade points must be a number.',
            'grade_points.min' => 'Grade points cannot be less than 0.',
            'grade_points.max' => 'Grade points cannot exceed 10.',
            'remarks.max' => 'Remarks cannot exceed 255 characters.',
        ];
    }
}