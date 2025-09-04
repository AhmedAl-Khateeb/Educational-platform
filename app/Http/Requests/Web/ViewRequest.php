<?php

namespace App\Http\Requests\Web;

use App\Helpers\ValidationRuleHelper;
use Illuminate\Foundation\Http\FormRequest;

class ViewRequest extends FormRequest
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
        $inUpdate = ! preg_match('/.*views$/', $this->url());
        return [
            'title' => 'array|between:2,2',
            'title.en' => ValidationRuleHelper::stringRules([
                'required' => $inUpdate ? 'sometimes' : 'required'
            ]),
            'title.ar' => ValidationRuleHelper::stringRules([
                'required' => $inUpdate ? 'sometimes' : 'required'
            ]),

            'description' => 'array|between:2,2',
            'description.en' =>  ValidationRuleHelper::stringRules([
                'required' => $inUpdate ? 'sometimes' : 'required'
            ]),
            'description.ar' =>  ValidationRuleHelper::stringRules([
                'required' => $inUpdate ? 'sometimes' : 'required'
            ]),
        ];
    }
}
