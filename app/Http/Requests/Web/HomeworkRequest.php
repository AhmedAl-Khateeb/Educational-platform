<?php

namespace App\Http\Requests\Web;

use App\Enums\FormatQuestionEnum;
use Illuminate\Foundation\Http\FormRequest;

class HomeworkRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'lesson_id'   => 'required|exists:lessons,id',
            'name'        => 'required|string|max:255',
            'degree'      => 'required|integer|min:1',
            'dateline'    => 'required|date_format:Y-m-d\TH:i',
            'description' => 'nullable|string',

            // ✅ الأسئلة القديمة
            'old_questions'              => 'nullable|array',
            'old_questions.*.id'         => 'nullable|exists:questions,id',
            'old_questions.*.question'   => 'required_with:old_questions|string',
            'old_questions.*.format'     => 'required_with:old_questions|in:1,2,3',

            // ✅ الأسئلة الجديدة
            'new_questions'              => 'nullable|array',
            'new_questions.*.question'   => 'required_with:new_questions|string',
            'new_questions.*.format'     => 'required_with:new_questions|in:1,2,3',
        ];

        // ✅ Validation إضافي حسب نوع السؤال
        foreach ($this->input('old_questions', []) as $index => $q) {
            switch ((int)($q['format'] ?? 0)) {
                case FormatQuestionEnum::MCQ:
                    $rules["old_questions.$index.options"]           = 'required|array|min:2';
                    $rules["old_questions.$index.options.*.text"]    = 'required|string';
                    $rules["old_questions.$index.options.*.is_correct"] = 'nullable|boolean';
                    break;

                case FormatQuestionEnum::TRUE_FALSE:
                    $rules["old_questions.$index.answer"] = 'required|in:True,False';
                    break;

                case FormatQuestionEnum::MATCHING:
                    $rules["old_questions.$index.pairs"]          = 'required|array|min:1';
                    $rules["old_questions.$index.pairs.*.left"]   = 'required|string';
                    $rules["old_questions.$index.pairs.*.right"]  = 'required|string';
                    break;
            }
        }

        foreach ($this->input('new_questions', []) as $index => $q) {
            switch ((int)($q['format'] ?? 0)) {
                case FormatQuestionEnum::MCQ:
                    $rules["new_questions.$index.options"]           = 'required|array|min:2';
                    $rules["new_questions.$index.options.*.text"]    = 'required|string';
                    $rules["new_questions.$index.options.*.is_correct"] = 'nullable|boolean';
                    break;

                case FormatQuestionEnum::TRUE_FALSE:
                    $rules["new_questions.$index.answer"] = 'required|in:True,False';
                    break;

                case FormatQuestionEnum::MATCHING:
                    $rules["new_questions.$index.pairs"]          = 'required|array|min:1';
                    $rules["new_questions.$index.pairs.*.left"]   = 'required|string';
                    $rules["new_questions.$index.pairs.*.right"]  = 'required|string';
                    break;
            }
        }

        return $rules;
    }
}
