<?php

namespace App\Services\Api;

use App\Enums\FormatQuestionEnum;
use App\Models\Question;
use App\Models\StudentHomeworkAnswer;
use Illuminate\Support\Facades\Auth;

class StudentAnswerService
{
    public function submitAnswers(array $answers, $testId)
    {

        $userId = Auth::id();

        $alreadySubmitted = StudentHomeworkAnswer::where('homework_id', $testId)
            ->where('user_id', $userId)
            ->exists();

        if ($alreadySubmitted) {
            return response()->json([
                'message' => 'لقد تم حل هذا الواجب مسبقًا.',
            ], 400);
        }

        foreach ($answers as $ans) {
            $question = Question::with('options')->findOrFail($ans['question_id']);

            switch ($ans['format']) {
                case 'MCQ':
                    foreach ($ans['answers'] as $choice) {
                        StudentHomeworkAnswer::create([
                            'homework_id' => $testId,
                            'user_id'     => Auth::id(),
                            'question_id' => $question->id,
                            'option_id'   => $choice['selected_option'] ?? null,
                        ]);
                    }
                    break;

                case 'TEXT':
                    foreach ($ans['answers'] as $choice) {
                        StudentHomeworkAnswer::create([
                            'homework_id' => $testId,
                            'user_id'     => Auth::id(),
                            'question_id' => $question->id,
                            'answer'      => $choice['text'] ?? null,
                        ]);
                    }
                    break;

                case 'TRUE_FALSE':
                    foreach ($ans['answers'] as $choice) {
                        StudentHomeworkAnswer::create([
                            'homework_id' => $testId,
                            'user_id'     => Auth::id(),
                            'question_id' => $question->id,
                            'answer'      => ($choice['value'] ?? false) ? 'true' : 'false',
                        ]);
                    }
                    break;

                case 'MATCHING':
                    // حذف الإجابات القديمة لهذا السؤال
                    StudentHomeworkAnswer::where('homework_id', $testId)
                        ->where('user_id', Auth::id())
                        ->where('question_id', $question->id)
                        ->delete();

                    foreach ($ans['answers'] as $pair) {
                        StudentHomeworkAnswer::create([
                            'homework_id' => $testId,
                            'user_id'     => Auth::id(),
                            'question_id' => $question->id,
                            'option_id'   => $pair['selected_real_id'] ?? null,
                            'answer'      => $pair['option_number'] ?? null,
                        ]);
                    }
                    break;
            }
        }

        return response()->json(['message' => __('dashboard.Answers saved successfully')]);
    }



    public function studentAnswers($userId)
    {
        $answers = StudentHomeworkAnswer::where('user_id', $userId)
            ->with('question')
            ->get()
            ->groupBy('question_id');

        $result = collect();
        foreach ($answers as $questionId => $studentAnswers) {
            $first = $studentAnswers->first();
            $result->push([
                'homework_id' => $first->homework_id,
                'question' => [
                    'id' => $first->question->id,
                    'text' => $first->question->question,
                    'type' => FormatQuestionEnum::getLabel($first->question->format),
                    'answers' => $studentAnswers->map(function ($ans) {
                        return [
                            'option_id' => $ans->option_id,
                            'answer_text' => $ans->answer,
                        ];
                    })->values(),
                ],
            ]);
        }
        return $result;
    }
}
