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
        switch ($data['format']) {
            case FormatQuestionEnum::MCQ:
                if (!empty($data['options'])) {
                    foreach ($data['options'] as $i => $opt) {
                        $answerId = $opt['id'] ?? null;
                        if ($answerId) {
                            // تحديث الإجابة الموجودة
                            $question->answers()->where('id', $answerId)->update([
                                'answer'     => $opt['text'] ?? '',
                                'is_correct' => in_array($i, $data['correct'] ?? []) ? 1 : 0,
                            ]);
                        } else {
                            // إنشاء جديدة إذا لم تكن موجودة
                            $question->answers()->create([
                                'answer'     => $opt['text'] ?? '',
                                'is_correct' => in_array($i, $data['correct'] ?? []) ? 1 : 0,
                            ]);
                        }
                    }
                }
                break;

            case FormatQuestionEnum::MATCHING:
                if (!empty($data['pairs'])) {
                    foreach ($data['pairs'] as $pair) {
                        $answerId = $pair['id'] ?? null;
                        if ($answerId) {
                            $question->answers()->where('id', $answerId)->update([
                                'answer'  => $pair['left'] ?? '',
                                'options' => $pair['right'] ?? '',
                            ]);
                        } else {
                            $question->answers()->create([
                                'answer'  => $pair['left'] ?? '',
                                'options' => $pair['right'] ?? '',
                                'is_correct' => 1,
                            ]);
                        }
                    }
                }
                break;

            // TRUE_FALSE و TEXT كما هي
            case FormatQuestionEnum::TRUE_FALSE:
            case FormatQuestionEnum::TEXT:
                $question->answers()->updateOrCreate([], [
                    'answer'     => $data['answer'] ?? '',
                    'is_correct' => 1,
                    'options'    => null,
                ]);
                break;
        }
    }


    public function delete(Question $question)
    {
        return $question->delete();
    }
}
