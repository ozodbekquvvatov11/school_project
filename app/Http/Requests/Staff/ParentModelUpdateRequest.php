<?php

namespace App\Http\Requests\Staff;

use App\Models\ParentModel;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Parent Model Update Request
 * 
 * Validates requests for updating parent records.
 * Only administrators can update parent records.
 * 
 * @package App\Http\Requests\Staff
 */
class ParentModelUpdateRequest extends FormRequest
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
        $parentId = $this->route('parent');
        $parent = ParentModel::find($parentId);
        $userId = $parent ? $parent->user_id : null;

        return [
            'full_name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $userId,
            'password' => 'nullable|string|min:8',
            'phone' => 'sometimes|string|max:20',
            'address' => 'nullable|string|max:500',
            'occupation' => 'nullable|string|max:100',
            'relationship' => 'nullable|string|in:Father,Mother,Guardian,Other',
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
            'full_name.max' => 'The full name cannot exceed 255 characters.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already registered.',
            'password.min' => 'The password must be at least 8 characters.',
            'phone.max' => 'The phone number cannot exceed 20 characters.',
            'address.max' => 'The address cannot exceed 500 characters.',
            'occupation.max' => 'The occupation cannot exceed 100 characters.',
            'relationship.in' => 'The relationship must be Father, Mother, Guardian, or Other.',
        ];
    }
}