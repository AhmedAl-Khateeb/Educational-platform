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

                // TEXT (المقالى)
                case 'TEXT':
                    $correctAnswerId = $question->answers()->where('is_correct', 1)->pluck('id')->first();
                    foreach ($ans['answers'] as $choice) {
                        $answerId = $choice['text'] ?? null; // ID اللي اختاره الطالب
                        StudentHomeworkAnswer::create([
                            'homework_id'   => $testId,
                            'user_id'       => $userId,
                            'question_id'   => $question->id,
                            'answer_id'     => $answerId,
                            'is_correct_id' => $correctAnswerId,
                        ]);
                    }
                    break;

                // TRUE_FALSE
                case 'TRUE_FALSE':
                    $correctAnswerId = $question->answers()->where('is_correct', 1)->pluck('id')->first();
                    foreach ($ans['answers'] as $choice) {
                        $valueId = $choice['value'] ?? null;
                        StudentHomeworkAnswer::create([
                            'homework_id'   => $testId,
                            'user_id'       => $userId,
                            'question_id'   => $question->id,
                            'answer_id'     => $valueId,
                            'is_correct_id' => ($correctAnswerId && $correctAnswerId == $valueId) ? $correctAnswerId : null,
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
                        return collect([
                            'option_id'   => $ans->option_id,
                            'answer_text' => $ans->answer,
                            'is_correct'   => $ans->is_correct,
                        ])->filter(fn($val) => !is_null($val))->all();
                    })->values(),
                ],
            ]);
        }
        return $result;
    }
}
