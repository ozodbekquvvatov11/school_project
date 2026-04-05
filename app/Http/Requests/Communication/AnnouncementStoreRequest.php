<?php

namespace App\Http\Requests\Communication;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Announcement Store Request
 * 
 * Validates requests for creating announcements.
 * Only administrators and teachers can create announcements.
 * 
 * @package App\Http\Requests\Communication
 */
class AnnouncementStoreRequest extends FormRequest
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
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'target_audience' => 'required|in:all,teachers,parents,students',
            'school_class_id' => 'nullable|exists:school_classes,id',
            'is_published' => 'boolean',
            'expires_at' => 'nullable|date',
            'published_at' => 'nullable|date',
        ];
    }

    /**
     * Prepare the data for validation.
     * 
     * @return void
     */
    protected function prepareForValidation()
    {
        if ($this->is_published && !$this->published_at) {
            $this->merge(['published_at' => now()]);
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
            'title.required' => 'The announcement title is required.',
            'content.required' => 'The announcement content is required.',
            'target_audience.required' => 'Please select the target audience.',
            'target_audience.in' => 'The target audience must be all, teachers, parents, or students.',
            'school_class_id.exists' => 'The selected class does not exist.',
            'expires_at.date' => 'Please provide a valid expiration date.',
        ];
    }
}