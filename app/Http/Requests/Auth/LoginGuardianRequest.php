<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use App\Traits\HttpResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Response;

class LoginGuardianRequest extends FormRequest
{
    use HttpResponse;

    public function rules(): array
    {
        return [
            'phone' => 'required|exists:users,phone',
            'password' => 'required|string|min:8',
        ];
    }


    public function failedValidation(Validator $validator): void
    {
        $firstError = collect($validator->errors()->all())->first();

        throw new HttpResponseException(response()->json([
            'message' => $firstError,
            'type' => 'error',
            'code' => Response::HTTP_UNPROCESSABLE_ENTITY,
            'showToast' => true,
        ], Response::HTTP_UNPROCESSABLE_ENTITY));
    }
}
