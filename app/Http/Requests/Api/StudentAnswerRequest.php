<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class StudentAnswerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'answers' => 'required|array',
            'answers.*.question_id' => 'required|exists:questions,id',
            'answers.*.format' => 'required|string|in:MCQ,TEXT,TRUE_FALSE,MATCHING',
            'answers.*.answers' => 'required|array',

            // MCQ
            'answers.*.answers.*.selected_option' => 'nullable|integer',

            // TEXT 
            'answers.*.answers.*.text' => 'nullable|integer',

            // TRUE_FALSE 
            'answers.*.answers.*.value' => 'nullable|integer',

            // MATCHING
            'answers.*.answers.*.left_id' => 'nullable|integer',
            'answers.*.answers.*.right_id' => 'nullable|integer',
        ];
    }
}
