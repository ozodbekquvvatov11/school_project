<?php

namespace App\Http\Requests\Exam;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Grading Scheme Store Request
 * 
 * Validates requests for creating grading schemes.
 * Only administrators can create grading schemes.
 * 
 * @package App\Http\Requests\Exam
 */
class GradingSchemeStoreRequest extends FormRequest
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
            'name' => 'required|string|max:100|unique:grading_schemes,name',
            'description' => 'nullable|string|max:500',
            'is_active' => 'sometimes|boolean',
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
            'name.required' => 'The grading scheme name is required.',
            'name.unique' => 'A grading scheme with this name already exists.',
            'name.max' => 'The scheme name cannot exceed 100 characters.',
            'description.max' => 'The description cannot exceed 500 characters.',
        ];
    }
}