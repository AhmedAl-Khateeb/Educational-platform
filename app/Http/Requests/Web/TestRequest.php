<?php

namespace App\Http\Requests\Web;

use Illuminate\Foundation\Http\FormRequest;

class TestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'lesson_id' => 'required|exists:lessons,id',
            'degree' => 'required|integer|min:0',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'description' => 'nullable|string',
            // 'question_ids' => 'nullable|array',
            // 'question_ids.*' => 'exists:questions,id',
            // 'new_questions' => 'nullable|array',
            // 'new_questions.*.question' => 'required|string|max:1000',
            // 'new_questions.*.format' => 'required|integer|in:1,2,3',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'اسم الاختبار مطلوب.',
            'name.string' => 'اسم الاختبار يجب أن يكون نص.',
            'name.max' => 'اسم الاختبار لا يمكن أن يزيد عن 255 حرف.',

            'lesson_id.required' => 'يجب اختيار درس.',
            'lesson_id.exists' => 'الدرس المختار غير موجود.',

            'degree.required' => 'درجة الاختبار مطلوبة.',
            'degree.integer' => 'درجة الاختبار يجب أن تكون رقم.',
            'degree.min' => 'درجة الاختبار لا يمكن أن تكون أقل من 0.',

            'start_time.required' => 'وقت بداية الاختبار مطلوب.',
            'start_time.date' => 'وقت البداية غير صالح.',

            'end_time.required' => 'وقت نهاية الاختبار مطلوب.',
            'end_time.date' => 'وقت النهاية غير صالح.',
            'end_time.after_or_equal' => 'وقت النهاية يجب أن يكون بعد أو مساوي لوقت البداية.',

            'question_ids.array' => 'الأسئلة المختارة غير صحيحة.',
            'question_ids.*.exists' => 'أحد الأسئلة المختارة غير موجود.',

            'new_questions.array' => 'الأسئلة الجديدة غير صحيحة.',
            'new_questions.*.question.required' => 'نص السؤال الجديد مطلوب.',
            'new_questions.*.format.required' => 'نوع السؤال الجديد مطلوب.',
            'new_questions.*.format.in' => 'نوع السؤال الجديد غير صحيح.',
        ];
    }
}
