<?php

namespace App\Http\Requests\Auth;

use App\Enums\AuthTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GuardianRegisterRequest extends FormRequest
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
        return [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|unique:users,phone',
            'email' => 'required|email|unique:users,email',
            'child_code' => [
                'required',
                'string',
                Rule::exists('users', 'child_code')->where(fn($query) => $query->where('type', AuthTypeEnum::STUDENT)),
            ],
            'password' => 'required|string|min:6|confirmed',
        ];
    }
}
