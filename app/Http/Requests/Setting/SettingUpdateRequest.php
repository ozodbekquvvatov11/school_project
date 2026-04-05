<?php

namespace App\Http\Requests\Setting;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Setting Update Request
 * 
 * Validates requests for batch updating system settings.
 * Only administrators can update settings.
 * 
 * @package App\Http\Requests\Setting
 */
class SettingUpdateRequest extends FormRequest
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
     * Expects an array of settings: ['site_name' => 'My School', 'email' => 'info@test.com']
     * 
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'settings' => 'required|array',
            'settings.*' => 'nullable|string',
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
            'settings.required' => 'Settings data is required.',
            'settings.array' => 'Settings must be provided as an array.',
        ];
    }
}