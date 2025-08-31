<?php

namespace App\Http\Requests\Web;

use App\Helpers\ValidationRuleHelper;
use Illuminate\Foundation\Http\FormRequest;

class LessonFileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $inUpdate = ! preg_match('/.*lesson_files$/', $this->url());
        return [
            'title' => ValidationRuleHelper::stringRules([
                'required' => !$inUpdate ? 'sometimes' : 'required',
            ]),
            'file_path' => ValidationRuleHelper::fileRules($inUpdate),
            'lesson_id' => ValidationRuleHelper::foreignKeyRules([
                'required' => !$inUpdate ? 'sometimes' : 'required',
            ])
        ];
    }
}
