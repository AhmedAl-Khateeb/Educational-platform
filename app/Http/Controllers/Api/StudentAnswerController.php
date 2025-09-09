<?php

namespace App\Http\Controllers\Api;

use App\Enums\AuthTypeEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StudentAnswerRequest;
use App\Models\StudentHomeworkAnswer;
use App\Services\Api\StudentAnswerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StudentAnswerController extends Controller
{
    protected $studentAnswerService;

    public function __construct(StudentAnswerService $service)
    {
        $this->studentAnswerService = $service;
    }


    public function submitAnswer(StudentAnswerRequest $request, $homeworkId)
    {
        $user = Auth::user();
        $userId = $user->id;
        $data = $request->validated();

        try {
            if (StudentHomeworkAnswer::where('homework_id', $homeworkId)
                ->where('user_id', $userId)
                ->exists()
            ) {
                return response()->json([
                    'message' => __('dashboard.This homework has already been solved')
                ], 400);
            }

            DB::beginTransaction();

            $saved = $this->studentAnswerService->submitAnswers($data['answers'], $homeworkId, $userId);

            if (!$saved) {
                DB::rollBack();
                return response()->json([
                    'message' => __('dashboard.Could not save answers')
                ], 400);
            }

            // حساب الدرجة لكل إجابة
            $studentAnswers = StudentHomeworkAnswer::where('homework_id', $homeworkId)
                ->where('user_id', $userId)
                ->get();

            $totalQuestions = $studentAnswers->count();
            $correctCount = 0;

            foreach ($studentAnswers as $answer) {
                $correctAnswerIds = $answer->question->answers()->where('is_correct', 1)->pluck('id')->toArray();

                $isCorrect = false;

                if (is_array($answer->answer_id)) {
                    if (array_intersect($answer->answer_id, $correctAnswerIds)) {
                        $isCorrect = true;
                    }
                } else {
                    if (in_array($answer->answer_id, $correctAnswerIds)) {
                        $isCorrect = true;
                    }
                }

                // تحديث درجة الإجابة لكل سؤال
                $answer->update(['degree' => $isCorrect ? 1 : 0]);

                if ($isCorrect) {
                    $correctCount++;
                }
            }

            $percentage = $totalQuestions > 0 ? round(($correctCount / $totalQuestions) * 100, 2) : 0;
            $wrongCount = $totalQuestions - $correctCount;

            DB::commit();

            return response()->json([
                'message' => __('dashboard.Answers saved successfully'),
                'total_questions' => $totalQuestions,
                'correct_answers' => $correctCount,
                'wrong_answers' => $wrongCount,
                'percentage' => $percentage
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => $e->getMessage(),
            ], 400);
        }
    }



    public function studentAnswers(Request $request)
    {
        $user = $request->user();
        $homeworkId = $request->query('homework_id');
        $response = $this->studentAnswerService->studentAnswers($user, $homeworkId, true);

        if (!$response['success']) {
            return response()->json([
                'message' => $response['message'],
                'code'    => 404,
                'type'    => 'error'
            ], 404);
        }

        if (empty($response['data'])) {
            return response()->json([
                'message' => $homeworkId
                    ? "لا توجد إجابات للواجب رقم {$homeworkId}"
                    : "لا توجد إجابات لهذا الطالب",
                'code'    => 404,
                'type'    => 'error'
            ], 404);
        }

        return response()->json([
            'data'     => $response['data'],
            'message'  => $response['message'],
            'code'     => 200,
            'type'     => 'success'
        ]);
    }
}
