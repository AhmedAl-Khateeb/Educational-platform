<?php

namespace App\Http\Requests\Web;

use App\Helpers\ValidationRuleHelper;
use Illuminate\Foundation\Http\FormRequest;

class LessonRequest extends FormRequest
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
        $inUpdate = ! preg_match('/.*lessons$/', $this->url());
        return [
            'title' => ValidationRuleHelper::stringRules([
                'required' => !$inUpdate ? 'sometimes' : 'required',
            ]),
            'course_id' => ValidationRuleHelper::foreignKeyRules([
                'required' => !$inUpdate ? 'sometimes' : 'required',
            ]),
            'video_url' => !$inUpdate
                ? ['sometimes', 'url']
                : ValidationRuleHelper::urlRules(true),

            'image' => ValidationRuleHelper::storeOrUpdateImageRules($inUpdate),
        ];
    }
}
