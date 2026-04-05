<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Student Remark Update Request
 * 
 * Validates requests for updating student remarks.
 * Only administrators and teachers can update remarks.
 * 
 * @package App\Http\Requests\Student
 */
class StudentRemarkUpdateRequest extends FormRequest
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
            'remark' => 'sometimes|string|min:5|max:1000',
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
            'remark.min' => 'The remark must be at least 5 characters.',
            'remark.max' => 'The remark cannot exceed 1000 characters.',
        ];
    }
}