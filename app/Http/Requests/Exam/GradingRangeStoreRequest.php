<?php

namespace App\Http\Requests\Exam;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Grading Range Store Request
 * 
 * Validates requests for creating grading ranges.
 * Only administrators can create grading ranges.
 * 
 * @package App\Http\Requests\Exam
 */
class GradingRangeStoreRequest extends FormRequest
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
            'grading_scheme_id' => 'required|exists:grading_schemes,id',
            'grade_name' => 'required|string|max:50',
            'min_percentage' => 'required|numeric|min:0|max:100|lt:max_percentage',
            'max_percentage' => 'required|numeric|min:0|max:100|gt:min_percentage',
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
            'grading_scheme_id.required' => 'Please select a grading scheme.',
            'grading_scheme_id.exists' => 'The selected grading scheme does not exist.',
            'grade_name.required' => 'The grade name is required.',
            'grade_name.max' => 'The grade name cannot exceed 50 characters.',
            'min_percentage.required' => 'The minimum percentage is required.',
            'min_percentage.numeric' => 'The minimum percentage must be a number.',
            'min_percentage.min' => 'The minimum percentage cannot be less than 0.',
            'min_percentage.max' => 'The minimum percentage cannot exceed 100.',
            'min_percentage.lt' => 'The minimum percentage must be less than the maximum percentage.',
            'max_percentage.required' => 'The maximum percentage is required.',
            'max_percentage.numeric' => 'The maximum percentage must be a number.',
            'max_percentage.min' => 'The maximum percentage cannot be less than 0.',
            'max_percentage.max' => 'The maximum percentage cannot exceed 100.',
            'max_percentage.gt' => 'The maximum percentage must be greater than the minimum percentage.',
            'grade_points.numeric' => 'Grade points must be a number.',
            'grade_points.min' => 'Grade points cannot be less than 0.',
            'grade_points.max' => 'Grade points cannot exceed 10.',
            'remarks.max' => 'Remarks cannot exceed 255 characters.',
        ];
    }
}