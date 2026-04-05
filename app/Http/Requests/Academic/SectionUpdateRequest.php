<?php

namespace App\Http\Requests\Academic;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Section Update Request
 * 
 * Validates requests for updating sections.
 * Ensures section names are unique within the same class, excluding the current section.
 * 
 * @package App\Http\Requests\Academic
 */
class SectionUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * 
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     * 
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => [
                'sometimes',
                'string',
                'max:255',
                Rule::unique('sections')->where(fn ($q) => 
                    $q->where('school_class_id', $this->input('school_class_id', $this->section->school_class_id))
                )->ignore($this->section)
            ],
            'school_class_id' => 'sometimes|exists:school_classes,id',
            'capacity' => 'nullable|integer|min:1',
            'is_active' => 'boolean',
            'teacher_id' => 'nullable|exists:teachers,id',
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
            'name.unique' => 'A section with this name already exists in this class.',
            'school_class_id.exists' => 'The selected class does not exist.',
            'capacity.integer' => 'The capacity must be a number.',
            'capacity.min' => 'The capacity must be at least 1.',
            'teacher_id.exists' => 'The selected teacher does not exist.',
        ];
    }
}