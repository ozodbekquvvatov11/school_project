<?php

namespace App\Http\Requests\Curriculum;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Subject Update Request
 * 
 * Validates requests for updating subjects.
 * Only administrators can update subjects.
 * 
 * @package App\Http\Requests\Curriculum
 */
class SubjectUpdateRequest extends FormRequest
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
            'name' => ['sometimes', 'string', 'max:255'],
            'code' => ['sometimes', 'string', 'max:20', Rule::unique('subjects')->ignore($this->subject)],
            'type' => ['sometimes', Rule::in(['theory', 'practical', 'both', 'elective'])],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['boolean'],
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
            'name.max' => 'The subject name cannot exceed 255 characters.',
            'code.unique' => 'A subject with this code already exists.',
            'code.max' => 'The subject code cannot exceed 20 characters.',
            'type.in' => 'The subject type must be theory, practical, both, or elective.',
            'description.max' => 'The description cannot exceed 1000 characters.',
        ];
    }
}