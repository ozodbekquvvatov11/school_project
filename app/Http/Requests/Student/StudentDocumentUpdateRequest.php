<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Student Document Update Request
 * 
 * Validates requests for updating student documents.
 * 
 * @package App\Http\Requests\Student
 */
class StudentDocumentUpdateRequest extends FormRequest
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
            'title' => 'sometimes|string|max:255',
            'document_type' => 'sometimes|string',
            'file_path' => 'nullable|file|mimes:pdf,jpg,png,doc,docx|max:2048',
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
            'title.max' => 'The title cannot exceed 255 characters.',
            'file_path.mimes' => 'The file must be a PDF, JPG, PNG, DOC, or DOCX file.',
            'file_path.max' => 'The file size cannot exceed 2MB.',
        ];
    }
}