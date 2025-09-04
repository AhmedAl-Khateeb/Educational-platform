<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            // 'email' => "nullable|email|unique:admins,email",
            'password' => 'nullable|string|min:8',
            'role_id' => 'nullable|numeric|exists:roles,id',
            'image' => 'nullable|mimes:jpeg,png,jpg,gif,svg|max:102400'
        ];
    }


    public function messages(): array
    {
        return [
            'name.required'     => __('Please enter the admin name'),
            'name.string'       => __('The name must be a string'),
            'name.max'          => __('The name may not be greater than 255 characters'),

            'email.required'    => __('Please enter an email address'),
            'email.email'       => __('Please enter a valid email address'),
            'email.unique'      => __('This email is already taken'),

            'password.required' => __('Please enter a password'),
            'password.string'   => __('The password must be a string'),
            'password.min'      => __('The password must be at least 8 characters'),

            'role_id.exists'    => __('The selected role does not exist'),

            'image.image'       => __('The uploaded file must be an image'),
            'image.mimes'       => __('The image must be a file of type: jpeg, png, jpg, gif, svg'),
            'image.max'         => __('The image may not be greater than 2MB'),
        ];
    }
}
