<?php

namespace App\Http\Resources\Api;

use App\Enums\FormatQuestionEnum;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentTestAnswerResource extends JsonResource
{
    public function toArray($request): array
    {
        $first = $this->first(); // أول إجابة عشان ناخد بيانات السؤال

        return [
            'homework_id' => $first->homework_id,
            'question' => [
                'id'   => $first->question->id,
                'text' => $first->question->question,
                'type' => $first->question->format->label(),
                'answers' => $this->map(function ($ans) {
                    return collect([
                        'option_id'   => $ans->option_id,
                        'answer_text' => $ans->answer,
                    ])->filter(fn($val) => !is_null($val))->all();
                })->values(),
            ],
        ];
    }
}
