<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Response;
use Illuminate\Contracts\Validation\Validator;

class AdminLoginRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'email'    => 'nullable|email|exists:admins,email',
            'password' => 'required|string|min:8',
        ];
    }

    public function messages()
    {
        return [
            'email.email'   => 'صيغة البريد الإلكتروني غير صحيحة',
            'email.exists'  => 'البريد الإلكتروني غير موجود',
            'phone.exists'  => 'رقم الهاتف غير موجود',
            'password.min'  => 'كلمة المرور يجب أن تكون 8 أحرف على الأقل',
        ];
    }

    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            redirect()->back()
                ->withErrors($validator)
                ->withInput()
        );
    }
}
