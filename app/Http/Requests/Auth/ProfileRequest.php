<?php

namespace App\Http\Requests\Auth;

use App\Enums\ClassEnum;
use App\Helpers\ValidationRuleHelper;
use Illuminate\Foundation\Http\FormRequest;
use App\Traits\HttpResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Contracts\Validation\Validator;

class ProfileRequest extends FormRequest
{
    use HttpResponse;

    public function rules(): array
    {
        $inUpdate = ! preg_match('/.*users$/', $this->url());
        return [
            'name' => 'nullable|string|max:255',
            'phone' => 'nullable|numeric|unique:users,phone,' . $this->user()->id,
            'image' => ValidationRuleHelper::storeOrUpdateImageRules($inUpdate),
            'country_id' => ValidationRuleHelper::foreignKeyRules([
                'required' => $inUpdate ? 'sometimes' : 'required',
            ]),
            'governorate_id' =>  ValidationRuleHelper::foreignKeyRules([
                'required' => $inUpdate ? 'sometimes' : 'required',
            ]),
            'class' => ValidationRuleHelper::enumRules(
                ClassEnum::getAvailable(),
                [
                    'required' => 'sometimes',
                ]
            ),

        ];
    }

    /**
     * @throws ValidationException
     */
    public function failedValidation(Validator $validator): void
    {
        $this->throwValidationException($validator);
    }
}
