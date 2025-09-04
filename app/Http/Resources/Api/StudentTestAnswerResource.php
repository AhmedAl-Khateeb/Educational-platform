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
            'start_time'  => $this->start_time?->format('d/m/Y H:i'),
            'end_time'    => $this->end_time?->format('d/m/Y H:i'),

            // الأسئلة والأجوبة
            'questions'   => ($this->questions ?? collect())->map(function ($question) {
                // تأكد إن القيمة رقم (int)
                $formatValue = (int) $question->format;

                // هات الاسم باستخدام enum
                $formatLabel = FormatQuestionEnum::getLabel($formatValue);

                $answers = match ($formatValue) {
                    FormatQuestionEnum::MCQ->value,
                    FormatQuestionEnum::TRUE_FALSE->value
                    => $question->answers->map(fn($ans) => [
                        'id'   => $ans->id,
                        'text' => $ans->answer,
                    ])->toArray(),

                    FormatQuestionEnum::MATCHING->value
                    => $question->answers->map(fn($ans) => [
                        'id'    => $ans->id,
                        'left'  => $ans->answer,
                        'right' => $ans->options,
                    ])->toArray(),

                    default => []
                };

                return [
                    'id'       => $question->id,
                    'question' => $question->question,
                    'format'   => FormatQuestionEnum::from($formatValue)->name,
                    'answers'  => $answers,
                ];
            })->filter(),
        ];
    }
}
