<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Student Document Store Request
 * 
 * Validates requests for uploading student documents.
 * Only administrators and teachers can upload documents.
 * 
 * @package App\Http\Requests\Student
 */
class StudentDocumentStoreRequest extends FormRequest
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
            'title' => 'required|string|max:255',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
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
            'title.required' => 'The document title is required.',
            'file.required' => 'Please select a file to upload.',
            'file.mimes' => 'The file must be a PDF, JPG, JPEG, or PNG file.',
            'file.max' => 'The file size cannot exceed 10MB.',
        ];
    }
}