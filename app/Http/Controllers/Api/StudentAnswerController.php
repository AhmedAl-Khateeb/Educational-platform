<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StudentAnswerRequest;
use App\Models\StudentHomeworkAnswer;
use App\Services\Api\StudentAnswerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentAnswerController extends Controller
{
    protected $studentAnswerService;

    public function __construct(StudentAnswerService $service)
    {
        $this->studentAnswerService = $service;
    }


    public function submitAnswer(StudentAnswerRequest $request, $testId)
    {
        $userId = Auth::id();
        $data = $request->validated();

        try {
            if (StudentHomeworkAnswer::where('homework_id', $testId)
                ->where('user_id', $userId)
                ->exists()
            ) {
                return response()->json([
                    'message' => __('dashboard.This homework has already been solved')
                ], 400);
            }

            $saved = $this->studentAnswerService->submitAnswers($data['answers'], $testId, $userId);

            if (!$saved) {
                return response()->json([
                    'message' => __('dashboard.Could not save answers')
                ], 400);
            }

            // حساب الدرجة
            $studentAnswers = StudentHomeworkAnswer::where('homework_id', $testId)
                ->where('user_id', $userId)
                ->get();

            $totalQuestions = $studentAnswers->count();
            $correctCount = 0;

            foreach ($studentAnswers as $answer) {
                $correctAnswerIds = $answer->question->answers()->where('is_correct', 1)->pluck('id')->toArray();

                if (is_array($answer->answer_id)) {
                    // اجابة الطالب array
                    if (array_intersect($answer->answer_id, $correctAnswerIds)) {
                        $correctCount++;
                    }
                } else {
                    if (in_array($answer->answer_id, $correctAnswerIds)) {
                        $correctCount++;
                    }
                }
            }

            $percentage = $totalQuestions > 0 ? round(($correctCount / $totalQuestions) * 100, 2) : 0;

            $wrongCount = $totalQuestions - $correctCount;

            return response()->json([
                'message' => __('dashboard.Answers saved successfully'),
                'total_questions' => $totalQuestions,
                'correct_answers' => $correctCount,
                'wrong_answers' => $wrongCount,
                'percentage' => $percentage
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 400);
        }
    }



    public function studentAnswers(Request $request)
    {
        $userId = $request->user()->id;
        $answers = $this->studentAnswerService->studentAnswers($userId);

        return response()->json(['data' => $answers]);
    }
}
