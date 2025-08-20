<?php

namespace App\Services\Web;

use App\Models\Question;
use App\Models\QuestionOption;

class QuestionOptionService
{
    public function getAll(Question $question)
    {
        return $question->options()->paginate(10);
    }

    public function store(Question $question, array $data)
    {
        return $question->options()->create([
            'option_text' => $data['option_text'],
            'is_correct' => $data['is_correct'] ?? 0,
        ]);
    }

    public function update(QuestionOption $option, array $data)
    {
        return $option->update([
            'option_text' => $data['option_text'],
            'is_correct' => $data['is_correct'] ?? 0,
        ]);
    }

    public function delete(QuestionOption $option)
    {
        return $option->delete();
    }
}
