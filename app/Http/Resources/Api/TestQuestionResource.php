<?php

namespace App\Http\Resources\Api;

use App\Enums\FormatQuestionEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TestQuestionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'start_time' => $this->start_time?->format('d/m/Y H:i'),
            'end_time' => $this->end_time?->format('d/m/Y H:i'),
            'questions' => ($this->tests ?? collect())->map(function ($testQuestion) {

                $question = $testQuestion->question;
                if (!$question) return null;

                $answers = [];
                switch ($question->format) {
                    case FormatQuestionEnum::MCQ:
                        $answers = ($question->answers ?? collect())->map(fn($ans) => [
                            'id' => $ans->id,
                            'text' => $ans->answer,
                        ])->toArray();
                        break;

                    case FormatQuestionEnum::MATCHING:
                        $answers = ($question->answers ?? collect())->map(fn($ans) => [
                            'id' => $ans->id,
                            'left' => $ans->answer,
                            'right' => $ans->options,
                        ])->toArray();
                        break;


                    case FormatQuestionEnum::TRUE_FALSE:
                        $answers = [
                            ['text' => __('dashboard.True')],
                            ['text' => __('dashboard.False')],
                        ];
                        break;

                    case FormatQuestionEnum::TEXT:
                        $answers = [
                            'text' => $question->answers->first()?->answer ?? '',
                        ];
                        break;
                }

                return [
                    'question_id' => $question->id,
                    'text' => $question->question,
                    'format' => FormatQuestionEnum::getLabel($question->format),
                    'answers' => $answers,
                ];
            })->filter(),
        ];
    }
}
