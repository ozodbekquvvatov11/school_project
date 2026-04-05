<?php

namespace App\Http\Requests\Academic;

use Illuminate\Foundation\Http\FormRequest;

/**
 * School Class Update Request
 * 
 * Validates requests for updating school classes.
 * 
 * @package App\Http\Requests\Academic
 */
class SchoolClassUpdateRequest extends FormRequest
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
            'name' => 'required|string|max:255|unique:school_classes,name,' . $this->schoolClass?->id,
            'level' => 'nullable|integer|min:1|max:12',
            'capacity' => 'nullable|integer|min:1',
            'description' => 'nullable|string',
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
            'name.required' => 'The class name is required.',
            'name.unique' => 'A class with this name already exists.',
            'level.integer' => 'The level must be a number.',
            'level.min' => 'The level must be at least 1.',
            'level.max' => 'The level cannot exceed 12.',
            'capacity.integer' => 'The capacity must be a number.',
            'capacity.min' => 'The capacity must be at least 1.',
        ];
    }
}