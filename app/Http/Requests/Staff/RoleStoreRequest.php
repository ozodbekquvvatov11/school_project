<?php

namespace App\Http\Requests\Staff;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Role Store Request
 * 
 * Validates requests for creating roles.
 * Only administrators can create roles.
 * 
 * @package App\Http\Requests\Staff
 */
class RoleStoreRequest extends FormRequest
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
            'name' => 'required|string|max:50|unique:roles,name',
            'slug' => 'required|string|max:50|unique:roles,slug',
            'description' => 'nullable|string|max:255',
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
            'name.required' => 'The role name is required.',
            'name.unique' => 'A role with this name already exists.',
            'name.max' => 'The role name cannot exceed 50 characters.',
            'slug.required' => 'The role slug is required.',
            'slug.unique' => 'A role with this slug already exists.',
            'slug.max' => 'The role slug cannot exceed 50 characters.',
            'description.max' => 'The description cannot exceed 255 characters.',
        ];
    }
}