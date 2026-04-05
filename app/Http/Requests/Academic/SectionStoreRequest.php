<?php

namespace App\Http\Requests\Academic;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Section Store Request
 * 
 * Validates requests for creating sections.
 * Ensures section names are unique within the same class.
 * 
 * @package App\Http\Requests\Academic
 */
class SectionStoreRequest extends FormRequest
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
                'required',
                'string',
                'max:255',
                Rule::unique('sections')->where(fn ($q) => 
                    $q->where('school_class_id', $this->school_class_id)
                )
            ],
            'school_class_id' => 'required|exists:school_classes,id',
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
            'name.required' => 'The section name is required.',
            'name.unique' => 'A section with this name already exists in this class.',
            'school_class_id.required' => 'Please select a class for this section.',
            'school_class_id.exists' => 'The selected class does not exist.',
            'capacity.integer' => 'The capacity must be a number.',
            'capacity.min' => 'The capacity must be at least 1.',
            'teacher_id.exists' => 'The selected teacher does not exist.',
        ];
    }
}