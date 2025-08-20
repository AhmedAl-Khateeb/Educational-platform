<?php

namespace App\Services\Web;

use App\Enums\FormatQuestionEnum;
use App\Enums\TypeQuestionEnum;
use App\Models\Question;
use App\Models\QuestionOption;
use Illuminate\Support\Facades\DB;

class QuestionService
{
    public function getAll()
    {
        return Question::with('options')->latest()->paginate(10);
    }


    public function store(array $data): Question
    {
        $questionData = collect($data)->only(['lesson_id', 'question', 'format', 'type'])->toArray();

        $question = Question::create($questionData);

        $this->syncOptions($question, $data);

        return $question;
    }

    public function update(Question $question, array $data): Question
    {
        $questionData = collect($data)->only(['lesson_id', 'question', 'format', 'type'])->toArray();

        $question->update($questionData);

        // امسح القديم واضف الجديد
        $question->options()->delete();

        $this->syncOptions($question, $data);

        return $question;
    }


    private function syncOptions(Question $question, array $data): void
    {
        // لو MCQ
        if ($data['format'] == FormatQuestionEnum::MCQ && isset($data['options'])) {
            foreach ($data['options'] as $option) {
                $question->options()->create([
                    'option_text' => $option['option_text'],
                    'is_correct'  => $option['is_correct'] ?? false,
                ]);
            }
        }

        // لو True/False
        if ($data['format'] == FormatQuestionEnum::TRUE_FALSE && isset($data['options'][0]['is_correct'])) {
            $isCorrect = $data['options'][0]['is_correct'];

            $answer = $isCorrect ? 'True' : 'False';

            $question->options()->create([
                'option_text' => $answer,
                'is_correct'  => 1,
            ]);
        }

        // لو Text
        if ($data['format'] == FormatQuestionEnum::TEXT && !empty($data['answer_text'])) {
            $question->options()->create([
                'option_text' => $data['answer_text'],
                'is_correct'  => 1, // دايمًا الإجابة الصحيحة
            ]);
        }
    }


    public function delete(Question $question)
    {
        return $question->delete();
    }
}
