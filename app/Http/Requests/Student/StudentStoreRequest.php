<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Student Store Request
 * 
 * Validates requests for creating student records.
 * 
 * @package App\Http\Requests\Student
 */
class StudentStoreRequest extends FormRequest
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
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'school_class_id' => ['required', 'exists:school_classes,id'],
            'section_id' => ['required', 'exists:sections,id'],
            'gender' => ['required', 'in:male,female,other'],
            'birth_date' => ['required', 'date'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'avatar' => ['nullable', 'image', 'max:2048', 'mimes:jpeg,png,jpg,gif'],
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
            'full_name.required' => 'The student\'s full name is required.',
            'email.required' => 'The email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already registered.',
            'password.required' => 'The password is required.',
            'password.min' => 'The password must be at least 6 characters.',
            'school_class_id.required' => 'Please select a class.',
            'school_class_id.exists' => 'The selected class does not exist.',
            'section_id.required' => 'Please select a section.',
            'section_id.exists' => 'The selected section does not exist.',
            'gender.required' => 'Please select a gender.',
            'gender.in' => 'Gender must be male, female, or other.',
            'birth_date.required' => 'The birth date is required.',
            'birth_date.date' => 'Please provide a valid birth date.',
            'phone.max' => 'The phone number cannot exceed 20 characters.',
            'address.max' => 'The address cannot exceed 500 characters.',
            'avatar.image' => 'The avatar must be an image file.',
            'avatar.max' => 'The avatar cannot exceed 2MB.',
            'avatar.mimes' => 'The avatar must be a JPEG, PNG, JPG, or GIF file.',
        ];
    }
}