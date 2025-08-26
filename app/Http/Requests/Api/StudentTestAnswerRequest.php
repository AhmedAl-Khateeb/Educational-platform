<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class StudentTestAnswerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'answers' => 'required|array',
            'answers.*.test_question_id' => 'nullable',
            'answers.*.format' => 'required|string|in:MCQ,TEXT,TRUE_FALSE,MATCHING',
            'answers.*.answers' => 'required|array',

            // MCQ
            'answers.*.answers.*.selected_option' => 'nullable|exists:question_options,id',

            // TEXT
            'answers.*.answers.*.text' => 'nullable|string',

            // TRUE_FALSE
            'answers.*.answers.*.value' => 'nullable|boolean',

            // MATCHING
            'answers.*.answers.*.option_number' => 'nullable|integer',
            'answers.*.answers.*.selected_real_id' => 'nullable',
        ];
    }
}
