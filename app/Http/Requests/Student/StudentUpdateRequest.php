<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Student;

/**
 * Student Update Request
 * 
 * Validates requests for updating student records.
 * All fields are optional for partial updates.
 * 
 * @package App\Http\Requests\Student
 */
class StudentUpdateRequest extends FormRequest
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
        // Fix: Get student ID from route and find the actual student
        $studentId = $this->route('student');
        $student = Student::find($studentId);
        $userId = $student ? $student->user_id : null;

        return [
            'full_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|unique:users,email,' . $userId,
            'password' => 'nullable|string|min:6',
            'birth_date' => 'nullable|date',
            'gender' => 'nullable|string|in:male,female,other',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'avatar' => 'nullable|image|max:5120|mimes:jpeg,png,jpg,gif',
            'school_class_id' => 'nullable|exists:school_classes,id',
            'section_id' => 'nullable|exists:sections,id',
            'parent_name' => 'nullable|string|max:255',
            'parent_email' => 'nullable|email',
            'parent_phone' => 'nullable|string|max:20',
            'parent_relation' => 'nullable|string|in:Father,Mother,Guardian,Other,father,mother,guardian,other',
            'parent_password' => 'nullable|string|min:6',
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
            'password.min' => 'The password must be at least 6 characters.',
            'gender.in' => 'Gender must be male, female, or other.',
            'phone.max' => 'The phone number cannot exceed 20 characters.',
            'address.max' => 'The address cannot exceed 500 characters.',
            'avatar.image' => 'The avatar must be an image file.',
            'avatar.max' => 'The avatar cannot exceed 5MB.',
            'avatar.mimes' => 'The avatar must be a JPEG, PNG, JPG, or GIF file.',
            'school_class_id.exists' => 'The selected class does not exist.',
            'section_id.exists' => 'The selected section does not exist.',
            'parent_email.email' => 'Please enter a valid parent email address.',
            'parent_phone.max' => 'The parent phone number cannot exceed 20 characters.',
            'parent_relation.in' => 'Parent relation must be Father, Mother, Guardian, or Other.',
            'parent_password.min' => 'The parent password must be at least 6 characters.',
        ];
    }
}
