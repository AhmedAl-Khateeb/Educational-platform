<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use App\Traits\HttpResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Contracts\Validation\Validator;

class VerifyOtpPasswordRequest extends FormRequest
{
    use HttpResponse;

    public function rules(): array
    {
        return [
            'email' => ['required', 'email'],
            'otp' => ['required', 'numeric'],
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
