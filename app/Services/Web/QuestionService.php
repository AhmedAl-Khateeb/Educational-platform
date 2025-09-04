<?php

namespace App\Services\Web;

use App\Enums\FormatQuestionEnum;
use App\Models\Question;

class QuestionService
{
    public function getAll()
    {
        return Question::with('answers')->latest()->paginate(10);
    }

    public function store(array $data): Question
    {
        $questionData = collect($data)->only(['question', 'format', 'bank', 'lesson_id'])->toArray();
        $question = Question::create($questionData);
        $this->syncAnswers($question, $data);
        return $question;
    }

    public function update(Question $question, array $data): Question
    {
        $questionData = collect($data)->only(['question', 'format', 'bank', 'lesson_id'])->toArray();
        $question->update($questionData);
        $this->syncAnswers($question, $data);
        return $question;
    }

    private function syncAnswers(Question $question, array $data): void
    {
        $question->answers()->delete(); // حذف أي إجابات قديمة أولاً

        switch ($data['format']) {
            case FormatQuestionEnum::MCQ->value:
                foreach ($data['answers'] ?? [] as $ans) {
                    $question->answers()->create([
                        'answer'     => $ans['text'] ?? '',
                        'is_correct' => isset($ans['is_correct']) ? (int)$ans['is_correct'] : 0,
                    ]);
                }
                break;

            case FormatQuestionEnum::MATCHING->value:
                foreach ($data['answers'] ?? [] as $pair) {
                    $question->answers()->create([
                        'answer'     => $pair['left'] ?? '',
                        'options'    => $pair['right'] ?? '',
                        'is_correct' => 1,
                    ]);
                }
                break;

            case FormatQuestionEnum::TRUE_FALSE->value:
                $correct = isset($data['answer']) && ($data['answer'] === 'true' || $data['answer'] == 1) ? 1 : 0;
                $question->answers()->create([
                    'answer'     => 'True',
                    'is_correct' => $correct,
                ]);
                $question->answers()->create([
                    'answer'     => 'False',
                    'is_correct' => !$correct,
                ]);
                break;
        }
    }

    public function delete(Question $question)
    {
        return $question->delete();
    }
}
