<?php

namespace App\Http\Resources\Api;

use App\Enums\FormatQuestionEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HomeworkResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'       => $this->id,
            'name'     => $this->name,
            'description' => $this->description,
            'dateline' => $this->dateline ? date('d/m/Y H:i', strtotime($this->dateline)) : null,
            'questions' => $this->questions->map(function ($question) {

                $answers = [];

                switch ($question->format) {
                    case FormatQuestionEnum::MCQ:
                        $answers = $question->answers->map(fn($ans) => [
                            'id'   => $ans->id,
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
                    'id'       => $question->id,
                    'question' => $question->question,
                    'format'   => FormatQuestionEnum::getLabel($question->format),
                    'answers'  => $answers,
                ];
            }),
        ];
    }
}
