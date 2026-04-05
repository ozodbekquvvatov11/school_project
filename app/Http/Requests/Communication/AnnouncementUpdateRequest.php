<?php

namespace App\Http\Requests\Communication;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Announcement Update Request
 * 
 * Validates requests for updating announcements.
 * All fields are optional for partial updates.
 * 
 * @package App\Http\Requests\Communication
 */
class AnnouncementUpdateRequest extends FormRequest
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
            'content' => 'sometimes|string',
            'target_audience' => 'sometimes|in:all,teachers,parents,students',
            'school_class_id' => 'nullable|exists:school_classes,id',
            'is_published' => 'boolean',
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
            'target_audience.in' => 'The target audience must be all, teachers, parents, or students.',
            'school_class_id.exists' => 'The selected class does not exist.',
        ];
    }
}