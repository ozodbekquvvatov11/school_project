<?php

namespace App\Http\Requests\Tracking;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Behavior Record Store Request
 * 
 * Validates requests for creating behavior records.
 * Only administrators and teachers can create behavior records.
 * 
 * @package App\Http\Requests\Tracking
 */
class BehaviorRecordStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * 
     * @return bool
     */
    public function authorize(): bool
    {
        return in_array((int)$this->user()->role_id, [1, 2]);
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
            'type' => 'required|in:merit,demerit',
            'category' => 'required|string|max:100',
            'points' => 'required|integer',
            'description' => 'required|string|max:500',
            'record_date' => 'required|date',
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
            'type.required' => 'Please select a behavior type.',
            'type.in' => 'The type must be merit or demerit.',
            'category.required' => 'The behavior category is required.',
            'category.max' => 'The category cannot exceed 100 characters.',
            'points.required' => 'The points value is required.',
            'points.integer' => 'Points must be a whole number.',
            'description.required' => 'A description of the behavior is required.',
            'description.max' => 'The description cannot exceed 500 characters.',
            'record_date.required' => 'The record date is required.',
            'record_date.date' => 'Please provide a valid date.',
        ];
    }
}