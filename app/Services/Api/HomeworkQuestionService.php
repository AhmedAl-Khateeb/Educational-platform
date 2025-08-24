<?php

namespace App\Services\Api;

use App\Models\HomeworkQuestion;

class HomeworkQuestionService
{
    public function addQuestions($id, array $questionIds)
    {
        foreach ($questionIds as $qid) {
            HomeworkQuestion::firstOrCreate([
                'homework_id' => $id,
                'question_id' => $qid
            ]);
        }
        return response()->json(['message' => 'Questions added']);
    }
}
