<?php

namespace App\Http\Requests\Web;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\FormatQuestionEnum;

class QuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'lesson_id'   => 'required|exists:lessons,id',
            'question'    => 'required|string',
            'format'      => 'required|integer|in:' . implode(',', [
                FormatQuestionEnum::MCQ,
                FormatQuestionEnum::TRUE_FALSE,
                FormatQuestionEnum::TEXT,
            ]),

            'options'     => 'required_if:format,' . FormatQuestionEnum::MCQ . '|array',
            'options.*.option_text' => 'required_if:format,' . FormatQuestionEnum::MCQ . '|string|max:255',
            'options.*.is_correct'  => 'nullable|boolean',

            'options.0.is_correct' => 'required_if:format,' . FormatQuestionEnum::TRUE_FALSE . '|boolean',

            'answer_text' => 'required_if:format,' . FormatQuestionEnum::TEXT . '|nullable|string',
        ];
    }
}
