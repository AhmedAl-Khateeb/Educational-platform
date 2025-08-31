<?php

namespace App\Http\Resources\Api;

use App\Enums\FormatQuestionEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentTestAnswerResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'description' => $this->description,
            'start_time'  => $this->start_time,
            'end_time'    => $this->end_time,
            'questions'   => $this->whenLoaded('questions', function () {
                return $this->questions->map(function ($question) {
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
                                'id'    => $ans->id,
                                'left'  => $ans->answer,
                                'right' => $ans->options,
                            ])->toArray();
                            break;


                        case FormatQuestionEnum::TRUE_FALSE:
                            $answers = $question->answers->map(fn($ans) => [
                                'id'         => $ans->id,
                                'text'       => $ans->answer,
                            ])->toArray();
                            break;
                    }

                    return [
                        'id'       => $question->id,
                        'question' => $question->question,
                        'format'   => FormatQuestionEnum::getLabel($question->format),
                        'answers'  => $answers,
                    ];
                });
            }),
        ];
    }
}
