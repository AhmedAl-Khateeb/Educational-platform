<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class HomeworkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'lesson_id' => 'required|exists:lessons,id',
            'name' => 'required|string',
            'degree' => 'required|integer',
            'dateline' => 'required|date_format:Y-m-d\TH:i',
            'description' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'lesson_id.required' => 'حقل الدرس مطلوب.',
            'lesson_id.exists'   => 'الدرس المختار غير موجود.',
            'name.required'      => 'اسم الواجب مطلوب.',
            'degree.required'    => 'الدرجة مطلوبة.',
            'degree.integer'     => 'الدرجة يجب أن تكون رقم.',
            'dateline.required'  => 'الموعد النهائي مطلوب.',
            'dateline.date_format' => 'صيغة الموعد النهائي غير صحيحة.',
        ];
    }
}
