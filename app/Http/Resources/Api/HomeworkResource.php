<?php

namespace App\Http\Resources\Api;

use App\Enums\FormatQuestionEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HomeworkResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'questions' => $this->questions->map(function ($question) {
                return [
                    'id' => $question->id,
                    'question' => $question->question,
                    'format' => \App\Enums\FormatQuestionEnum::getLabel($question->format),
                    'options' => in_array($question->format, [\App\Enums\FormatQuestionEnum::MCQ, \App\Enums\FormatQuestionEnum::MATCHING])
                        ? $question->options->values()->map(function ($option, $index) {
                            return [
                                'number' => $index + 1,
                                'option_text' => $option->option_text,
                                'real_id' => $option->id,
                            ];
                        })
                        : [],

                ];
            }),

        ];
    }
}
