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
        $rules = [
            'question'  => 'required|string',
            'format'    => 'required|in:' . implode(',', FormatQuestionEnum::getAvailable()),
            'bank'      => 'nullable|in:0,1',
        ];

        switch ((int) $this->input('format')) {
            case FormatQuestionEnum::MCQ:
                $rules['options'] = 'required|array|min:2';
                $rules['options.*.text'] = 'required|string';
                $rules['options.*.is_correct'] = 'nullable|boolean';
                break;

            case FormatQuestionEnum::TRUE_FALSE:
                $rules['answer'] = 'required|in:True,False';
                break;

            case FormatQuestionEnum::MATCHING:
                $rules['pairs'] = 'required|array|min:1';
                $rules['pairs.*.left'] = 'required|string';
                $rules['pairs.*.right'] = 'required|string';
                break;
        }

        return $rules;
    }
}
