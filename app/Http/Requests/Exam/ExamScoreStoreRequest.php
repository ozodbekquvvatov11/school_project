<?php

namespace App\Http\Requests\Exam;

use App\Models\Exam;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Class Exam Score Store Request
 * 
 * Validates requests for storing exam scores.
 * 
 * @package App\Http\Requests\Exam
 */
class ExamScoreStoreRequest extends FormRequest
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
            'exam_id' => 'required|exists:exams,id',
            'student_id' => [
                'required',
                'exists:students,id',
                Rule::unique('exam_scores')->where(function ($query) {
                    return $query->where('exam_id', $this->exam_id);
                })
            ],
            'score' => [
                'required',
                'numeric',
                'min:0',
                function ($attribute, $value, $fail) {
                    $exam = Exam::find($this->exam_id);
                    if ($exam && $value > $exam->total_marks) {
                        $fail("The marks ($value) cannot exceed the exam total ({$exam->total_marks}).");
                    }
                },
            ],
            'teacher_remarks' => 'nullable|string|max:500',
        ];
    }
}