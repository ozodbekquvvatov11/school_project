<?php

namespace App\Http\Requests\Staff;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Teacher Store Request
 * 
 * Validates requests for creating teacher records.
 * Only administrators can create teacher records.
 * 
 * @package App\Http\Requests\Staff
 */
class TeacherStoreRequest extends FormRequest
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
            'phone' => 'nullable|string|max:20',
            'qualification' => 'nullable|string|max:255',
            'joining_date' => 'nullable|date',
            'address' => 'nullable|string|max:500',
            'bio' => 'nullable|string|max:1000',
            'status' => 'nullable|in:active,inactive,on_leave',
            'avatar' => 'nullable|image|max:2048|mimes:jpeg,png,jpg,gif',
            'subjects' => 'nullable|array',
            'subjects.*' => 'string|max:100',
            'classes_taught' => 'nullable|array',
            'classes_taught.*' => 'string|max:100',
        ];
    }

    /**
     * Prepare the data for validation.
     * Handle JSON strings from Tom Select
     */
    protected function prepareForValidation()
    {
        // Decode subjects if it's a JSON string
        if ($this->has('subjects') && is_string($this->subjects)) {
            $subjects = json_decode($this->subjects, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $this->merge(['subjects' => $subjects]);
            }
        }
        
        // Decode classes_taught if it's a JSON string
        if ($this->has('classes_taught') && is_string($this->classes_taught)) {
            $classes = json_decode($this->classes_taught, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $this->merge(['classes_taught' => $classes]);
            }
        }
    }

    /**
     * Get custom error messages for validation rules.
     * 
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'full_name.required' => 'The teacher\'s full name is required.',
            'email.required' => 'The email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already registered.',
            'password.required' => 'The password is required.',
            'password.min' => 'The password must be at least 8 characters.',
            'status.in' => 'The status must be active, inactive, or on_leave.',
            'avatar.image' => 'The avatar must be an image file.',
            'avatar.max' => 'The avatar cannot exceed 2MB.',
            'avatar.mimes' => 'The avatar must be a JPEG, PNG, JPG, or GIF file.',
            'subjects.array' => 'Subjects must be a valid list.',
            'classes_taught.array' => 'Classes taught must be a valid list.',
        ];
    }
}