<?php

namespace App\Http\Requests\Tracking;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Behavior Record Update Request
 * 
 * Validates requests for updating behavior records.
 * Only administrators and teachers can update behavior records.
 * 
 * @package App\Http\Requests\Tracking
 */
class BehaviorRecordUpdateRequest extends FormRequest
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
            'student_id' => 'sometimes|required|exists:students,id',
            'type' => 'sometimes|in:merit,demerit',
            'category' => 'sometimes|string|max:100',
            'points' => 'sometimes|integer',
            'description' => 'sometimes|string|max:500',
            'record_date' => 'sometimes|date',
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
            'student_id.required' => 'The student ID is required when updating student.',
            'student_id.exists' => 'The selected student does not exist.',
            'type.in' => 'The type must be merit or demerit.',
            'category.max' => 'The category cannot exceed 100 characters.',
            'points.integer' => 'Points must be a whole number.',
            'description.max' => 'The description cannot exceed 500 characters.',
            'record_date.date' => 'Please provide a valid date.',
        ];
    }
}