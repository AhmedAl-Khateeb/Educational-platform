<?php

namespace App\Http\Resources\Api;

use App\Enums\FormatQuestionEnum;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentTestAnswerResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'test_question_id' => $this->test_question_id,
            'question_id' => $this->question->id,
            'question_text' => $this->question->question,
            'format' => FormatQuestionEnum::getLabel($this->question->format),
            'student_answers' => $this->groupAnswers(),
        ];
    }

    private function groupAnswers(): array
    {
        $answers = [];

        if ($this->option) {
            $answers[] = $this->option->option_text;
        }

        if ($this->answer) {
            $answers[] = $this->answer;
        }

        return $answers;
    }
}
