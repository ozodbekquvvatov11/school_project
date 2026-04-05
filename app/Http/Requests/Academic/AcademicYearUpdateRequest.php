<?php

namespace App\Http\Requests\Academic;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Academic Year Update Request
 * 
 * Validates requests for updating academic years.
 * Only administrators can update academic years.
 * 
 * @package App\Http\Requests\Academic
 */
class AcademicYearUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * 
     * @return bool
     */
    public function authorize(): bool
    {
        return $this->user()->role_id === 1;
    }

    /**
     * Get the validation rules that apply to the request.
     * 
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $academicYearId = $this->route('academic_year')->id;

        return [
            'name' => "sometimes|string|max:255|unique:academic_years,name,{$academicYearId}",
            'start_date' => 'sometimes|date',
            'end_date' => 'sometimes|date|after:start_date',
            'description' => 'nullable|string',
            'is_current' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Prepare the data for validation.
     * 
     * @return void
     */
    protected function prepareForValidation()
    {
        $this->merge([
            'is_current' => $this->boolean('is_current', false),
            'is_active' => $this->boolean('is_active', true),
        ]);
    }

    /**
     * Get custom error messages for validation rules.
     * 
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.unique' => 'An academic year with this name already exists.',
            'end_date.after' => 'The end date must be after the start date.',
        ];
    }
}
