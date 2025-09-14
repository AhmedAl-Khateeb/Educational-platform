<?php

namespace App\Services\Api;

use App\Enums\AuthTypeEnum;
use App\Enums\FormatQuestionEnum;
use App\Models\Admin;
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

        return true;
    }




    public function studentAnswers($user, $homeworkId = null, $withSummary = false)
    {
        $student = User::where('child_code', $user->child_code)
            ->where('type', AuthTypeEnum::STUDENT)
            ->orderBy('id', 'asc')
            ->first();

        $targetUserId = $student ? $student->id : $user->id;

        $answers = StudentHomeworkAnswer::where('user_id', $targetUserId)
            ->when($homeworkId, fn($q) => $q->where('homework_id', $homeworkId))
            ->with(['question', 'answer'])
            ->get()
            ->groupBy('homework_id');

        $result = collect();

        foreach ($answers as $hwId => $studentAnswers) {
            $questionsGrouped = $studentAnswers->groupBy('question_id');
            $questionsResult  = collect();

            $totalQuestions = 0;
            $correctAnswers = 0;
            $wrongAnswers   = 0;

            foreach ($questionsGrouped as $questionId => $answersGroup) {
                $first = $answersGroup->first();
                $totalQuestions++;
                if ($first->degree > 0) {
                    $correctAnswers++;
                } else {
                    $wrongAnswers++;
                }

                $questionsResult->push([
                    'question_id' => $first->question->id ?? null,
                    'text'        => $first->question->question ?? null,
                    'type'        => FormatQuestionEnum::getLabel($first->question->format ?? null),
                    'answers'     => $answersGroup->map(fn($ans) => [
                        'option_id'  => $ans->answer_id,
                        'answer'     => $ans->answer?->answer,
                        'is_correct' => $ans->is_correct_id,
                    ])->values(),
                ]);
            }

            $homeworkData = [
                'homework_id' => $hwId,
                'questions'   => $questionsResult,
            ];

            if ($withSummary) {
                $homeworkData['summary'] = [
                    'total_questions' => $totalQuestions,
                    'correct_answers' => $correctAnswers,
                    'wrong_answers'   => $wrongAnswers,
                    'percentage'      => $totalQuestions > 0 ? round(($correctAnswers / $totalQuestions) * 100, 2) : 0,
                ];
            }

            $result->push($homeworkData);
        }

        if ($result->isEmpty()) {
            return [
                'success' => false,
                'message' => $homeworkId
                    ? "لا توجد إجابات للواجب رقم {$homeworkId}"
                    : "لا توجد إجابات لهذا الطالب",
                'data'    => [],
            ];
        }

        return [
            'success' => true,
            'message' => 'تم جلب بيانات الإجابات بنجاح',
            'data'    => $result,
        ];
    }
}
