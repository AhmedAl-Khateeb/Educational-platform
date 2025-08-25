<?php

namespace App\Http\Resources\Api;

use App\Enums\FormatQuestionEnum;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentAnswerResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'homework_id' => $this->homework_id,
            'question' => [
                'id' => $this->question->id,
                'text' => $this->question->question,
                'type' => FormatQuestionEnum::getLabel($this->question->format),
                'answers' => $this->answers->map(function ($ans) {
                    return [
                        'option_id' => $ans->option_id,
                        'answer_text' => $ans->answer,
                    ];
                }),
            ],
        ];
    }
}
