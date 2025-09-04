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
            'id'          => $this->id,
            'name'        => $this->name,
            'description' => $this->description,
            'start_time'  => $this->start_time?->format('d/m/Y H:i'),
            'end_time'    => $this->end_time?->format('d/m/Y H:i'),
            'questions'   => ($this->tests ?? collect())->map(function ($testQuestion) {

                $question = $testQuestion->question;
                if (!$question) return null;

                // إذا format string، حوله للرقم
                $formatValue = $question->format;
                if (is_string($formatValue)) {
                    switch ($formatValue) {
                        case 'MCQ':
                            $formatValue = FormatQuestionEnum::MCQ->value;
                            break;
                        case 'True/False':
                            $formatValue = FormatQuestionEnum::TRUE_FALSE->value;
                            break;
                        case 'Matching':
                            $formatValue = FormatQuestionEnum::MATCHING->value;
                            break;
                        default:
                            $formatValue = 0;
                    }
                }

                $answers = [];
                switch ($formatValue) {
                    case FormatQuestionEnum::MCQ->value:
                        $answers = ($question->answers ?? collect())->map(fn($ans) => [
                            'id'   => $ans->id,
                            'text' => $ans->answer,
                        ])->toArray();
                        break;

                    case FormatQuestionEnum::MATCHING->value:
                        $answers = ($question->answers ?? collect())->map(fn($ans) => [
                            'id'   => $ans->id,
                            'left' => $ans->answer,
                            'right' => $ans->options,
                        ])->toArray();
                        break;

                    case FormatQuestionEnum::TRUE_FALSE->value:
                        $answers = [
                            ['text' => __('dashboard.True')],
                            ['text' => __('dashboard.False')],
                        ];
                        break;
                }

                return [
                    'question_id' => $question->id,
                    'text'        => $question->question,
                    'format'      => FormatQuestionEnum::getLabel($formatValue),
                    'answers'     => $answers,
                ];
            })->filter(),
        ];
    }
}
