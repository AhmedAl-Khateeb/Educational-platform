<?php

namespace App\Http\Resources\Api;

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
                'type' => $this->question->type,
                'answer' => [
                    'option_id' => $this->option_id,
                    'answer_text' => $this->answer,
                ],
            ],
        ];
    }
}
