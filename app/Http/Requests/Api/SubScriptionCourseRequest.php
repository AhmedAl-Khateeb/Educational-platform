<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class SubScriptionCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'package_id' => 'required|in:1,2,3',
            'lesson_id'  => 'nullable|exists:lessons,id',
            'month'      => 'nullable|integer|min:1|max:12|required_if:package_id,2',
            'semester'       => 'nullable|integer|in:1,2|required_if:package_id,3',
        ];
    }

    public function messages(): array
    {
        return [
            'month.required_if' => 'يجب اختيار رقم الشهر عند الاشتراك الشهري',
            'semester.required_if'  => 'يجب اختيار رقم الترم عند الاشتراك الفصلي',
        ];
    }
}
