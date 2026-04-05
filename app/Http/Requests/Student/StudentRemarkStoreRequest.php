<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Student Remark Store Request
 * 
 * Validates requests for creating student remarks.
 * Only administrators and teachers can create remarks.
 * 
 * @package App\Http\Requests\Student
 */
class StudentRemarkStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * 
     * @return bool
     */
    public function authorize(): bool
    {
        return in_array($this->user()->role_id, [1, 2]);
    }

    /**
     * Get the validation rules that apply to the request.
     * 
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'student_id' => 'required|exists:students,id',
            'remark' => 'required|string|min:5|max:1000',
            'category' => 'in:academic,behavior,medical,general',
            'is_private' => 'boolean',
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
            'student_id.required' => 'The student ID is required.',
            'student_id.exists' => 'The selected student does not exist.',
            'remark.required' => 'The remark is required.',
            'remark.min' => 'The remark must be at least 5 characters.',
            'remark.max' => 'The remark cannot exceed 1000 characters.',
            'category.in' => 'The category must be academic, behavior, medical, or general.',
        ];
    }
}