<?php

namespace App\Http\Resources\Api;

use App\Enums\FormatQuestionEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TestQuestionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $question = $this->question;
        return [
            'test_question_id' => $this->id,
            'question_id' => $question->id,
            'text' => $question->question,
            'type' => FormatQuestionEnum::getLabel($this->question->format),
            'options' => $question->options ?? [],
        ];
    }
}
