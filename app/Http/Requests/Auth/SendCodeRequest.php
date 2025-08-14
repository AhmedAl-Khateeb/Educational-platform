<?php

namespace App\Http\Requests\Auth;

use App\Helpers\ValidationRuleHelper;
use Illuminate\Foundation\Http\FormRequest;
use App\Traits\HttpResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Contracts\Validation\Validator;

class SendCodeRequest extends FormRequest
{
    use HttpResponse;

    public function rules(): array
    {
        return [
            'email' => ValidationRuleHelper::emailRules(),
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
