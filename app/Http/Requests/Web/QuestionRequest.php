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
            'format' => 'required|string|in:' . implode(',', [
                FormatQuestionEnum::MCQ,
                FormatQuestionEnum::TRUE_FALSE,
                FormatQuestionEnum::TEXT,
                FormatQuestionEnum::MATCHING,
            ]),


            // MCQ
            'options'            => 'required_if:format,' . FormatQuestionEnum::MCQ . '|array',
            'options.*.text'     => 'required_if:format,' . FormatQuestionEnum::MCQ . '|string|max:255',
            'options.*.is_correct' => 'nullable|boolean',

            // True/False
            'answer' => 'required_if:format,' . FormatQuestionEnum::TRUE_FALSE . '|in:True,False',

            // Text
            'answer_text' => 'required_if:format,' . FormatQuestionEnum::TEXT . '|string',

            // Matching
            'pairs'         => 'required_if:format,' . FormatQuestionEnum::MATCHING . '|array',
            'pairs.*.left'  => 'required_if:format,' . FormatQuestionEnum::MATCHING . '|string|max:255',
            'pairs.*.right' => 'required_if:format,' . FormatQuestionEnum::MATCHING . '|string|max:255',
        ];
    }
}
