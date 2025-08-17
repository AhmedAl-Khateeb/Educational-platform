<?php

namespace App\Http\Requests\Web;

use App\Helpers\ValidationRuleHelper;
use Illuminate\Foundation\Http\FormRequest;

class ParentRequest extends FormRequest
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
        $inUpdate = ! preg_match('/.*users$/', $this->url());
        return [
            'name' => ValidationRuleHelper::stringRules([
                'required' => !$inUpdate ? 'sometimes' : 'required',
            ]),
            'phone' => ValidationRuleHelper::stringRules([
                'required' => !$inUpdate ? 'sometimes' : 'required',
            ]),
            'email' => ValidationRuleHelper::stringRules([
                'required' => !$inUpdate ? 'sometimes' : 'required',
            ]),
        ];
    }
}
