<?php

namespace App\Services\Api;

use App\Enums\AuthTypeEnum;
use App\Enums\FormatQuestionEnum;
use App\Models\Admin;
use App\Models\Question;
use App\Models\StudentTestAnswer;
use App\Models\Test;
use App\Models\User;
use App\Notifications\DashboardNotification;
use Illuminate\Support\Facades\Auth;

class TestService
{
    public function submitAnswers(array $answers, $testId, $userId)
    {
        $user = Auth::user();

        // منع إعادة الحل
        if (StudentTestAnswer::where('test_id', $testId)
            ->where('user_id', $userId)
            ->exists()
        ) {
            return response()->json(['message' => 'لقد تم حل هذا الامتحان مسبقًا.'], 400);
        }

        foreach ($answers as $ans) {
            $question = Question::findOrFail($ans['question_id']);

            switch ($ans['format']) {
                case 'MCQ':
                    $correctAnswerId = $question->answers()->where('is_correct', 1)->pluck('id')->first();
                    foreach ($ans['answers'] as $choice) {
                        $selectedOption = $choice['selected_option'] ?? null;
                        StudentTestAnswer::create([
                            'test_id'       => $testId,
                            'user_id'       => $userId,
                            'question_id'   => $question->id,
                            'answer_id'     => $selectedOption,
                            'is_correct_id' => $correctAnswerId,
                        ]);
                    }
                    break;

                case 'TRUE_FALSE':
                    foreach ($ans['answers'] as $choice) {
                        $value = $choice['value'] ?? null; // true/false أو 1/0
                        $correctAnswer = $question->answers()->where('is_correct', 1)->first();

                        $selectedAnswer = $question->answers()
                            ->where('answer', $value ? 'True' : 'False')
                            ->first();

                        StudentTestAnswer::create([
                            'test_id'       => $testId,
                            'user_id'       => $userId,
                            'question_id'   => $question->id,
                            'answer_id'     => $selectedAnswer ? $selectedAnswer->id : null,
                            'is_correct_id' => $correctAnswer ? $correctAnswer->id : null,
                        ]);
                    }
                    break;


                case 'MATCHING':
                    StudentTestAnswer::where('test_id', $testId)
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
                            StudentTestAnswer::create([
                                'test_id'       => $testId,
                                'user_id'       => $userId,
                                'question_id'   => $question->id,
                                'answer_id'     => $correctAnswer ? $correctAnswer->id : json_encode([$leftId, $rightId]),
                                'is_correct_id' => $correctAnswer->id,
                            ]);
                        } else {
                            StudentTestAnswer::create([
                                'test_id'       => $testId,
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
        $test = Test::find($testId);
        foreach ($admins as $admin) {
            $admin->notify(new DashboardNotification("الطالب {$user->name} حل امتحان: {$test->name}."));
        }

        return true;
    }



    public function studentAnswers($user, $testId = null, $withSummary = false)
    {
        $student = User::where('child_code', $user->child_code)
            ->where('type', AuthTypeEnum::STUDENT)
            ->orderBy('id', 'asc')
            ->first();

        $targetUserId = $student ? $student->id : $user->id;

        $answers = StudentTestAnswer::where('user_id', $targetUserId)
            ->when($testId, fn($q) => $q->where('test_id', $testId))
            ->with(['question', 'answer'])
            ->get()
            ->groupBy('test_id');

        $result = collect();


        foreach ($answers as $tId => $testAnswers) {
            $questionsGrouped = $testAnswers->groupBy('question_id');
            $questionsResult  = collect();

            $totalQuestions = 0;
            $correctAnswer  = 0;
            $wrongAnswer    = 0;
            $totalScore     = 0;
            $fullMark       = 0;

            foreach ($questionsGrouped as $questionId => $studentAnswers) {
                $first = $studentAnswers->first();
                $fullMark += $first->question->degree ?? 1;

                $totalQuestions += $studentAnswers->count();
                $correctAnswer  += $studentAnswers->sum('degree');
                $wrongAnswer    += $studentAnswers->count() - $studentAnswers->sum('degree');

                $questionIsCorrect = $studentAnswers->every(fn($a) => (int)$a->degree > 0);
                if ($questionIsCorrect) {
                    $totalScore += $first->question->degree ?? 1;
                }

                $questionsResult->push([
                    'question_id' => $first->question->id,
                    'text'        => $first->question->question,
                    'type'        => FormatQuestionEnum::getLabel($first->question->format),
                    'answers'     => $studentAnswers->map(fn($ans) => [
                        'option_id'  => $ans->answer_id,
                        'answer'     => $ans->answer?->answer,
                        'is_correct' => $ans->is_correct_id,
                    ])->values(),
                ]);
            }

            $percentage = $totalQuestions > 0
                ? round(($correctAnswer / $totalQuestions) * 100, 2)
                : 0;

            $testData = [
                'test_id'   => $tId,
                'questions' => $questionsResult,
            ];

            if ($withSummary) {
                $testData['summary'] = [
                    'total_questions' => $totalQuestions,
                    'correct_answers' => $correctAnswer,
                    'wrong_answers'   => $wrongAnswer,
                    'percentage'      => $percentage,
                ];
            }

            $result->push($testData);
        }

        if ($result->isEmpty()) {
            return [
                'success' => false,
                'message' => $testId ? 'لا يوجد بيانات لهذا الامتحان' : 'لا يوجد بيانات للطالب',
                'data'    => [],
            ];
        }

        return [
            'success' => true,
            'message' => 'تم جلب بيانات الإجابات بنجاح',
            'data'    => $result,
        ];
    }



    public function index()
    {
        $user = auth()->user();

        $tests = Test::with(['questions.answers'])
            ->where('status', true)
            ->whereHas('lesson', function ($q) use ($user) {
                $q->whereHas('course', function ($q2) use ($user) {
                    $q2->where('grade_id', $user->grade_id)
                        ->where('section_id', $user->section_id)
                        ->where('status', true);
                })->where('status', true);
            })
            ->paginate(10);

        return $tests;
    }


    public function show($testId, $userId)
    {
        $user = User::findOrFail($userId);
        $test = Test::with('questions.answers')->findOrFail($testId);
        // منع إعادة الحل
        if (StudentTestAnswer::where('test_id', $testId)
            ->where('user_id', $userId)
            ->exists()
        ) {
            throw new \Exception('لقد تم حل هذا الامتحان مسبقًا.');
        }
        // علشان لما الوقت يخلص مايدخلش تانى
        if (now()->greaterThan($test->end_time)) {
            throw new \Exception('انتهى وقت الامتحان');
        }

        $test = Test::with('questions.answers')
            ->where('status', true)
            ->whereHas('lesson.course', function ($q) use ($user) {
                $q->where('grade_id', $user->grade_id)
                    ->where('section_id', $user->section_id)
                    ->where('status', true);
            })
            ->findOrFail($testId);

        return $test;
    }
}
