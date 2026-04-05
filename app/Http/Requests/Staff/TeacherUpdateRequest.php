<?php

namespace App\Http\Requests\Staff;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Teacher;
use Illuminate\Support\Facades\Log;

/**
 * Teacher Update Request
 * 
 * Validates requests for updating teacher records.
 * 
 * @package App\Http\Requests\Staff
 */
class TeacherUpdateRequest extends FormRequest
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
        Log::info('TeacherUpdateRequest - All data:', $this->all());
        
        $routeParam = $this->route('teacher') ?? $this->route('id');
        $teacherId = ($routeParam instanceof Teacher) ? $routeParam->id : $routeParam;

        $teacher = Teacher::find($teacherId);
        $userId = $teacher ? $teacher->user_id : null;

        Log::info('TeacherUpdateRequest - Teacher ID: ' . $teacherId . ', User ID: ' . $userId);

        return [
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($userId)],
            'password' => ['nullable', 'string', 'min:6'],
            'qualification' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'joining_date' => ['nullable', 'date'],
            'address' => ['nullable', 'string', 'max:500'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'status' => ['nullable', 'in:active,inactive,on_leave'],
            'avatar' => ['nullable', 'image', 'max:2048', 'mimes:jpeg,png,jpg,gif'],
            'subjects' => ['nullable', 'array'],
            'subjects.*' => ['string', 'max:100'],
            'classes_taught' => ['nullable', 'array'],
            'classes_taught.*' => ['string', 'max:100'],
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation()
    {
        Log::info('TeacherUpdateRequest - Before prepare:', $this->all());
        
        // Decode subjects if it's a JSON string
        if ($this->has('subjects') && is_string($this->subjects)) {
            $subjects = json_decode($this->subjects, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $this->merge(['subjects' => $subjects]);
                Log::info('Decoded subjects:', $subjects);
            }
        }
        
        // Decode classes_taught if it's a JSON string
        if ($this->has('classes_taught') && is_string($this->classes_taught)) {
            $classes = json_decode($this->classes_taught, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $this->merge(['classes_taught' => $classes]);
                Log::info('Decoded classes_taught:', $classes);
            }
        }
        
        Log::info('TeacherUpdateRequest - After prepare:', $this->all());
    }

    /**
     * Get custom error messages for validation rules.
     * 
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'full_name.required' => 'The teacher\'s full name is required.',
            'email.required' => 'The email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already registered.',
            'password.min' => 'The password must be at least 6 characters.',
            'qualification.max' => 'The qualification cannot exceed 255 characters.',
            'phone.max' => 'The phone number cannot exceed 20 characters.',
            'avatar.image' => 'The avatar must be an image file.',
            'avatar.max' => 'The avatar cannot exceed 2MB.',
            'avatar.mimes' => 'The avatar must be a JPEG, PNG, JPG, or GIF file.',
            'subjects.array' => 'Subjects must be a valid list.',
            'classes_taught.array' => 'Classes taught must be a valid list.',
        ];
    }
}