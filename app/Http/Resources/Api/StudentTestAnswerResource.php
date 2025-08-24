<?php

namespace App\Http\Resources\Api;

use App\Enums\FormatQuestionEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentTestAnswerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'test_question_id' => $this->test_question_id,
            'question_id' => $this->question->id,
            'question_text' => $this->question->question,
            'type' => $this->question->format,
            'student_answer' => [
                'option_id' => $this->option_id,
                'answer_text' => $this->answer,
            ],
            // 'score' => $this->score,
            // 'correct_answer' => $this->question->format == FormatQuestionEnum::MATCHING ? $this->question->correct_answer_pairs : $this->question->correct_answer,
        ];
    }
}
