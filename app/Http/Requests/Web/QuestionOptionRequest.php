<?php

namespace App\Http\Requests\Web;

use Illuminate\Foundation\Http\FormRequest;

class QuestionOptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'option_text' => 'required|string|max:255',
            'is_correct' => 'nullable|boolean',
        ];
    }
}
