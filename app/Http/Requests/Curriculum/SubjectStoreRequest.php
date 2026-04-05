<?php

namespace App\Http\Requests\Curriculum;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Subject Store Request
 * 
 * Validates requests for creating subjects.
 * Only administrators can create subjects.
 * 
 * @package App\Http\Requests\Curriculum
 */
class SubjectStoreRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:20', 'unique:subjects,code'],
            'type' => ['required', Rule::in(['theory', 'practical', 'both', 'elective'])],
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
            'name.required' => 'The subject name is required.',
            'code.required' => 'The subject code is required.',
            'code.unique' => 'A subject with this code already exists.',
            'code.max' => 'The subject code cannot exceed 20 characters.',
            'type.required' => 'Please select the subject type.',
            'type.in' => 'The subject type must be theory, practical, both, or elective.',
            'description.max' => 'The description cannot exceed 1000 characters.',
        ];
    }
}