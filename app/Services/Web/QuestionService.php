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
        $questionData = collect($data)->only(['question', 'format', 'bank'])->toArray();
        $question = Question::create($questionData);
        $this->syncAnswers($question, $data);
        return $question;
    }

    public function update(Question $question, array $data): Question
    {
        $questionData = collect($data)->only(['question', 'format', 'bank'])->toArray();
        $question->update($questionData);
        $this->syncAnswers($question, $data);
        return $question;
    }

    private function syncAnswers(Question $question, array $data): void
    {
        $question->answers()->delete();

        switch ($data['format']) {
            case FormatQuestionEnum::MCQ:
                if (!empty($data['options'])) {
                    foreach ($data['options'] as $i => $opt) {
                        $question->answers()->create([
                            'answer'     => is_array($opt) ? ($opt['text'] ?? '') : $opt, // يدعم مصفوفة أو نص مباشر
                            'is_correct' => in_array($i, $data['correct'] ?? []) ? 1 : 0, // تحقق من الـ checkbox
                            'options'    => null,
                        ]);
                    }
                }
                break;


            case FormatQuestionEnum::TRUE_FALSE:
                $question->answers()->create([
                    'answer'     => $data['answer'] ?? 0,
                    'is_correct' => 1,
                    'options'    => null,
                ]);
                break;

            case FormatQuestionEnum::TEXT:
                $question->answers()->create([
                    'answer'     => $data['answer'] ?? '',
                    'is_correct' => 1,
                    'options'    => null,
                ]);
                break;

            case FormatQuestionEnum::MATCHING:
                if (!empty($data['pairs'])) {
                    foreach ($data['pairs'] as $pair) {
                        $question->answers()->create([
                            'answer'     => $pair['left'] ?? '',
                            'is_correct' => 1,
                            'options'    => $pair['right'] ?? '',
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
