<?php

namespace App\Http\Requests\Auth;

use App\Helpers\ValidationRuleHelper;
use Illuminate\Foundation\Http\FormRequest;
use App\Traits\HttpResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Contracts\Validation\Validator;

class ChangePassworddRequest extends FormRequest
{
    use HttpResponse;

    public function rules(): array
    {
         return [
            'old_password' => [
                'required',
                'current_password',
            ],
            'new_password' => ValidationRuleHelper::defaultPasswordRules(),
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
