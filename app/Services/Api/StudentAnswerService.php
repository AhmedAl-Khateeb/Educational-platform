<?php

namespace App\Services\Api;

use App\Enums\FormatQuestionEnum;
use App\Models\Admin;
use App\Models\Answer;
use App\Models\Homework;
use App\Models\Question;
use App\Models\StudentHomeworkAnswer;
use App\Models\User;
use App\Notifications\DashboardNotification;
use Illuminate\Support\Facades\Auth;

class StudentAnswerService
{
    public function submitAnswers(array $answers, $testId, $userId)
    {
        $user = Auth::user();

        // منع إعادة الحل
        if (StudentHomeworkAnswer::where('homework_id', $testId)
            ->where('user_id', $userId)
            ->exists()
        ) {
            return response()->json(['message' => 'لقد تم حل هذا الواجب مسبقًا.'], 400);
        }

        foreach ($answers as $ans) {
            $question = Question::findOrFail($ans['question_id']);

            switch ($ans['format']) {

                // MCQ
                case 'MCQ':
                    $correctAnswerId = $question->answers()->where('is_correct', 1)->pluck('id')->first();
                    foreach ($ans['answers'] as $choice) {
                        $selectedOption = $choice['selected_option'] ?? null;
                        StudentHomeworkAnswer::create([
                            'homework_id'   => $testId,
                            'user_id'       => $userId,
                            'question_id'   => $question->id,
                            'answer_id'     => $selectedOption,
                            'is_correct_id' => $correctAnswerId,
                        ]);
                    }
                    break;

                case 'TRUE_FALSE':
                    $correctAnswer = $question->answers()->where('is_correct', 1)->first();
                    foreach ($ans['answers'] as $choice) {
                        // إيجاد الـ answer_id الذي يطابق اختيار الطالب
                        $selectedAnswer = $question->answers()
                            ->where('answer', $choice['value'] ? 'True' : 'False')
                            ->first();

                        StudentHomeworkAnswer::create([
                            'homework_id'   => $testId,
                            'user_id'       => $userId,
                            'question_id'   => $question->id,
                            'answer_id'     => $selectedAnswer ? $selectedAnswer->id : null,
                            'is_correct_id' => $correctAnswer ? $correctAnswer->id : null,
                        ]);
                    }
                    break;

                case 'MATCHING':
                    StudentHomeworkAnswer::where('homework_id', $testId)
                        ->where('user_id', $userId)
                        ->where('question_id', $question->id)
                        ->delete();

                    $correctAnswers = $question->answers()->where('is_correct', 1)->get();

                    foreach ($ans['answers'] as $pair) {
                        $leftId  = $pair['left_id'] ?? null;
                        $rightId = $pair['right_id'] ?? null;

                        $correctAnswer = $correctAnswers->first(function ($ans) use ($leftId, $rightId) {
                            return $ans->id == $rightId;
                        });

                        if ($correctAnswer) {
                            StudentHomeworkAnswer::create([
                                'homework_id'   => $testId,
                                'user_id'       => $userId,
                                'question_id'   => $question->id,
                                'answer_id'     => $correctAnswer->id,
                                'is_correct_id' => $correctAnswer->id,
                            ]);
                        } else {
                            StudentHomeworkAnswer::create([
                                'homework_id'   => $testId,
                                'user_id'       => $userId,
                                'question_id'   => $question->id,
                                'answer_id'     => json_encode([$leftId, $rightId]),
                                'is_correct_id' => $correctAnswers->pluck('id')->first() ?? null,
                            ]);
                        }
                    }
                    break;
            }
        }

        // إشعار الأدمن
        $admins = Admin::all();
        $homework = Homework::find($testId);
        foreach ($admins as $admin) {
            $admin->notify(new DashboardNotification("الطالب {$user->name} حل واجب: {$homework->name}."));
        }

        return response()->json(['message' => 'تم حفظ الإجابات بنجاح']);
    }





    public function studentAnswers($userId)
    {
        $answers = StudentHomeworkAnswer::where('user_id', $userId)
            ->with('question')
            ->get()
            ->groupBy('homework_id');

        $result = collect();
        foreach ($answers as $testId => $testAnswers) {
            $questionsGrouped = $testAnswers->groupBy('question_id');
            $questionsResult = collect();

            foreach ($questionsGrouped as $questionId => $studentAnswers) {
                $first = $studentAnswers->first();
                $questionsResult->push([
                    'question_id' => $first->question->id,
                    'text' => $first->question->question,
                    'type' => FormatQuestionEnum::getLabel($first->question->format),
                    'answers' => $studentAnswers->map(fn($ans) => [
                        'option_id' => $ans->answer_id,
                        'answer' => $ans->answer ? $ans->answer->answer : null,
                        'is_correct' => $ans->is_correct_id,
                        // 'correct_answer_text' => $ans->isCorrect ? $ans->isCorrect->answer : null,
                    ])->values(),
                ]);
            }

            $result->push([
                'homework_id' => $testId,
                'questions' => $questionsResult,
            ]);
        }
        return $result;
    }
}
