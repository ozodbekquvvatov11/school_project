<?php

namespace App\Http\Requests\Staff;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Role Update Request
 * 
 * Validates requests for updating roles.
 * Only administrators can update roles.
 * 
 * @package App\Http\Requests\Staff
 */
class RoleUpdateRequest extends FormRequest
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
            'name' => 'sometimes|string|max:50|unique:roles,name,' . $this->role->id,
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
            'name.unique' => 'A role with this name already exists.',
            'name.max' => 'The role name cannot exceed 50 characters.',
            'description.max' => 'The description cannot exceed 255 characters.',
        ];
    }
}