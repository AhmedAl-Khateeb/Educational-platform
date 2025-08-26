<?php

namespace App\Services\Api;

use App\Models\StudentTestAnswer;
use App\Models\TestQuestion;

class TestService
{
    public function submitTestAnswers(array $answers, $testId)
    {
        $userId = auth()->id();

        // تحقق إذا الطالب حل أي سؤال من هذا الامتحان مسبقًا
        $alreadySubmitted = StudentTestAnswer::whereIn(
            'test_question_id',
            TestQuestion::where('test_id', $testId)->pluck('id')
        )->where('user_id', $userId)->exists();

        if ($alreadySubmitted) {
            $previousAnswers = StudentTestAnswer::with(['question', 'option'])
                ->whereIn('test_question_id', TestQuestion::where('test_id', $testId)->pluck('id'))
                ->where('user_id', $userId)
                ->get();

            return response()->json([
                'message' => 'لقد تم حل هذا الامتحان مسبقًا.',
                'answers' => $previousAnswers
            ], 400);
        }

        $submittedAnswers = [];

        foreach ($answers as $ans) {
            $question = TestQuestion::findOrFail($ans['test_question_id']);

            switch ($ans['format']) {
                case 'MCQ':
                    foreach ($ans['answers'] as $choice) {
                        $record = StudentTestAnswer::create([
                            'test_question_id' => $question->id,
                            'user_id' => $userId,
                            'question_id' => $question->question_id,
                            'option_id' => $choice['selected_option'] ?? null,
                            'answer' => null,
                        ]);
                        $submittedAnswers[] = $record->load('question', 'option');
                    }
                    break;

                case 'TEXT':
                    foreach ($ans['answers'] as $choice) {
                        $record = StudentTestAnswer::create([
                            'test_question_id' => $question->id,
                            'user_id' => $userId,
                            'question_id' => $question->question_id,
                            'option_id' => null,
                            'answer' => $choice['text'] ?? null,
                        ]);
                        $submittedAnswers[] = $record->load('question');
                    }
                    break;

                case 'TRUE_FALSE':
                    foreach ($ans['answers'] as $choice) {
                        $record = StudentTestAnswer::create([
                            'test_question_id' => $question->id,
                            'user_id' => $userId,
                            'question_id' => $question->question_id,
                            'option_id' => null,
                            'answer' => ($choice['value'] ?? false) ? 'true' : 'false',
                        ]);
                        $submittedAnswers[] = $record->load('question');
                    }
                    break;

                case 'MATCHING':
                    foreach ($ans['answers'] as $pair) {
                        $record = StudentTestAnswer::create([
                            'test_question_id' => $question->id,
                            'user_id' => $userId,
                            'question_id' => $question->question_id,
                            'option_id' => $pair['selected_real_id'] ?? null,
                            'answer' => $pair['option_number'] ?? null,
                        ]);
                        $submittedAnswers[] = $record->load('question', 'option');
                    }
                    break;
            }
        }

        return response()->json([
            'message' => __('dashboard.Answers saved successfully'),
        ]);
    }
}
