<?php

namespace App\Http\Requests\Setting;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Setting Store Request
 * 
 * Validates requests for creating system settings.
 * Only administrators can create settings.
 * 
 * @package App\Http\Requests\Setting
 */
class SettingStoreRequest extends FormRequest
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
        return [
            'key' => 'required|string|max:100|unique:settings,key',
            'value' => 'required|string',
            'group' => 'nullable|string|max:50',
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
            'key.required' => 'The setting key is required.',
            'key.unique' => 'A setting with this key already exists.',
            'key.max' => 'The setting key cannot exceed 100 characters.',
            'value.required' => 'The setting value is required.',
            'group.max' => 'The group name cannot exceed 50 characters.',
        ];
    }
}