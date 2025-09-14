<?php

namespace App\Http\Requests\Web;

use App\Enums\PackagesTypeEnum;
use App\Helpers\ValidationRuleHelper;
use Illuminate\Foundation\Http\FormRequest;

class PackageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $inUpdate = ! preg_match('/.*packages$/', $this->url());
        return [
            'name' => 'array|between:2,2',
            'name.ar' => ValidationRuleHelper::stringRules([
                'required' => $inUpdate ? 'sometimes' : 'required'
            ]),
            'name.en' => ValidationRuleHelper::stringRules([
                'required' => $inUpdate ? 'sometimes' : 'required'
            ]),
            'duration' => 'required|in:' . implode(',', PackagesTypeEnum::getAvailable()),
            'price' => 'required|numeric|min:0',
            // 'grade_id' => ValidationRuleHelper::foreignKeyRules([
            //     'required' => $inUpdate ? 'sometimes' : 'required'
            // ]),
            // 'section_id' => ValidationRuleHelper::foreignKeyRules([
            //     'required' => $inUpdate ? 'sometimes' : 'required'
            // ])
        ];
    }
}
