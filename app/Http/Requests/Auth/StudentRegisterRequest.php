<?php

namespace App\Http\Requests\Auth;

use App\Enums\ClassEnum;
use App\Helpers\ValidationRuleHelper;
use Illuminate\Foundation\Http\FormRequest;


class StudentRegisterRequest extends FormRequest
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
            'email' => 'nullable|email|unique:users,email',
            'country_id' => 'required|exists:countries,id',
            'governorate_id' => 'required|exists:governorates,id',
            'class' => ValidationRuleHelper::enumRules(
                ClassEnum::getAvailable(),
                [
                    'required' => 'sometimes',
                ]
            ),
            'password' => 'required|string|min:6|confirmed',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'الاسم مطلوب.',
            'name.string' => 'الاسم يجب أن يكون نصاً.',
            'name.max' => 'الاسم لا يمكن أن يزيد عن 255 حرفاً.',

            'phone.required' => 'رقم الهاتف مطلوب.',
            'phone.string' => 'رقم الهاتف يجب أن يكون نصاً.',
            'phone.max' => 'رقم الهاتف لا يمكن أن يزيد عن 255 حرفاً.',
            'phone.unique' => 'رقم الهاتف مستخدم مسبقاً.',

            'email.email' => 'صيغة البريد الإلكتروني غير صحيحة.',
            'email.unique' => 'البريد الإلكتروني مستخدم مسبقاً.',

            'governorate_id' => 'required|exists:governorates,id',
            'country_id' => 'required|exists:countries,id',

            'class.required' => 'الصف الدراسي مطلوب.',
            'class.in' => 'الصف الدراسي المختار غير صحيح.',

            'password.required' => 'كلمة المرور مطلوبة.',
            'password.string' => 'كلمة المرور يجب أن تكون نصاً.',
            'password.min' => 'كلمة المرور يجب أن تكون على الأقل 6 حروف.',
            'password.confirmed' => 'تأكيد كلمة المرور غير مطابق.',
        ];
    }
}
