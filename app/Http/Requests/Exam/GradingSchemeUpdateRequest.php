<?php

namespace App\Http\Requests\Exam;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Grading Scheme Update Request
 * 
 * Validates requests for updating grading schemes.
 * Only administrators can update grading schemes.
 * 
 * @package App\Http\Requests\Exam
 */
class GradingSchemeUpdateRequest extends FormRequest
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
            'name' => ['sometimes', 'string', 'max:100', Rule::unique('grading_schemes')->ignore($this->grading_scheme)],
            'description' => 'nullable|string|max:500',
            'is_active' => 'boolean',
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
            'name.unique' => 'A grading scheme with this name already exists.',
            'name.max' => 'The scheme name cannot exceed 100 characters.',
            'description.max' => 'The description cannot exceed 500 characters.',
        ];
    }
}