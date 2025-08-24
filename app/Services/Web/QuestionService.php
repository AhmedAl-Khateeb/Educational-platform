<?php

namespace App\Services\Web;

use App\Enums\FormatQuestionEnum;
use App\Models\Question;
use App\Models\Answer;

class QuestionService
{
    public function getAll()
    {
        return Question::with('answers')->latest()->paginate(10);
    }

    public function store(array $data): Question
    {
        $questionData = collect($data)->only(['lesson_id', 'question', 'format', 'bank'])->toArray();

        $question = Question::create($questionData);

        $this->syncAnswers($question, $data);

        return $question;
    }


    public function update(Question $question, array $data): Question
    {
        $questionData = collect($data)->only(['lesson_id', 'question', 'format', 'bank'])->toArray();

        $question->update($questionData);

        $this->syncAnswers($question, $data);

        return $question;
    }

    private function syncAnswers(Question $question, array $data): void
    {
        // امسح القديم
        $question->answers()->delete();

        switch ($data['format']) {
            case FormatQuestionEnum::MCQ:
                if (!empty($data['options'])) {
                    foreach ($data['options'] as $option) {
                        $question->answers()->create([
                            'answer'     => $option['text'] ?? '',
                            'is_correct' => !empty($option['is_correct']) ? 1 : 0,
                        ]);
                    }
                }
                break;

            case FormatQuestionEnum::TRUE_FALSE:
                $correct = $data['answer'] ?? 'False';
                foreach (['True', 'False'] as $val) {
                    $question->answers()->create([
                        'answer'     => $val,
                        'is_correct' => $val === $correct ? 1 : 0,
                    ]);
                }
                break;

            case FormatQuestionEnum::TEXT:
                $question->answers()->create([
                    'answer'     => $data['answer_text'] ?? '',
                    'is_correct' => 1,
                ]);
                break;

            case FormatQuestionEnum::MATCHING:
                if (!empty($data['pairs'])) {
                    foreach ($data['pairs'] as $pair) {
                        $question->answers()->create([
                            'answer'     => json_encode([
                                'left'  => $pair['left'] ?? '',
                                'right' => $pair['right'] ?? ''
                            ]),
                            'is_correct' => 1,
                        ]);
                    }
                }
                break;
        }
    }



    public function delete(Question $question)
    {
        return $question->delete();
    }
}
