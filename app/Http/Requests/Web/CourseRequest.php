<?php

namespace App\Http\Requests\Web;

use App\Enums\ClassEnum;
use App\Helpers\ValidationRuleHelper;
use Illuminate\Foundation\Http\FormRequest;

class CourseRequest extends FormRequest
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
            'name' => 'array|between:2,2',
            'name.ar' => ValidationRuleHelper::stringRules(),
            'name.en' => ValidationRuleHelper::stringRules(),

            'description' => 'array|between:2,2',
            'description.ar' => ValidationRuleHelper::longTextRules(),
            'description.en' => ValidationRuleHelper::longTextRules(),

            // 'price' => 'nullable|numeric',
            'category_id' => 'required|exists:categories,id',
            'grade_id' => 'required|exists:grades,id',
            'section_id' => 'required|exists:sections,id',

            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'status' => 'required|in:1,0',
            'video_url' => 'nullable|url',
            'month' => 'nullable|integer|min:1|max:12',
            'semester' => 'nullable|integer|min:1|max:2',
        ];
    }
}
