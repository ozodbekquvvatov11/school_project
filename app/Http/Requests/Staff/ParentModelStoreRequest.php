<?php

namespace App\Http\Requests\Staff;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Parent Model Store Request
 * 
 * Validates requests for creating parent records.
 * Only administrators can create parent records.
 * 
 * @package App\Http\Requests\Staff
 */
class ParentModelStoreRequest extends FormRequest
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
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'phone' => 'required|string|max:20',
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
            'full_name.required' => 'The parent\'s full name is required.',
            'email.required' => 'The email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already registered.',
            'password.required' => 'The password is required.',
            'password.min' => 'The password must be at least 8 characters.',
            'phone.required' => 'The phone number is required.',
            'relationship.in' => 'The relationship must be Father, Mother, Guardian, or Other.',
        ];
    }
}