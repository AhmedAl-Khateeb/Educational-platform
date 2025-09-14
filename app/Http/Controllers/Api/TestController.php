<?php

namespace App\Http\Controllers\Api;

use App\Enums\AuthTypeEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StudentTestAnswerRequest;
use App\Http\Resources\Api\StudentTestAnswerResource;
use App\Models\StudentTestAnswer;
use App\Services\Api\TestService;
use App\Traits\HttpResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TestController extends Controller
{
    use HttpResponse;

    public function __construct(private readonly TestService $testService) {}



    public function submitAnswer(StudentTestAnswerRequest $request, $testId)
    {
        $user = Auth::user();
        $userId = $user->id;
        $data = $request->validated();

        try {
            // منع إعادة الحل
            if (StudentTestAnswer::where('test_id', $testId)->where('user_id', $userId)->exists()) {
                return response()->json([
                    'message' => __('dashboard.This test has already been solved')
                ], 400);
            }

            DB::beginTransaction(); // بدء المعاملة

            // حفظ الإجابات
            $saved = $this->testService->submitAnswers($data['answers'], $testId, $userId);

            if (!$saved) {
                DB::rollBack();
                return response()->json([
                    'message' => __('dashboard.Could not save answers')
                ], 400);
            }

            // جلب الإجابات بعد الحفظ
            $studentAnswers = StudentTestAnswer::where('test_id', $testId)
                ->where('user_id', $userId)
                ->get();

            $totalQuestions = $studentAnswers->count();
            $correctCount = 0;

            // تحديث الدرجة لكل سؤال وحساب الصحيح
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

                // تخزين الدرجة لكل سؤال
                $answer->update(['degree' => $isCorrect ? 1 : 0]);

                if ($isCorrect) {
                    $correctCount++;
                }
            }

            $wrongCount = $totalQuestions - $correctCount;
            $percentage = $totalQuestions > 0 ? round(($correctCount / $totalQuestions) * 100, 2) : 0;

            DB::commit(); // تأكيد الحفظ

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
        $userId = $request->user();
        $testId = $request->query('test_id');
        $response = $this->testService->studentAnswers($userId, $testId, true);

        if (!$response['success']) {
            return response()->json([
                'message' => $response['message'],
                'code'    => 404,
                'type'    => 'error'
            ], 404);
        }

        if (empty($response['data'])) {
            return response()->json([
                'message' => $testId
                    ? "لا توجد إجابات للواجب رقم {$testId}"
                    : "لا توجد إجابات لهذا الطالب",
                'code'    => 404,
                'type'    => 'error'
            ], 404);
        }

        return response()->json([
            'data' => $response['data'],
            'message' => $response['message'],
            'code' => 200,
            'type' => 'success'
        ]);
    }


    public function index()
    {
        $tests = $this->testService->index();
        return $this->paginatedResponse($tests, StudentTestAnswerResource::class);
    }


    public function show($id)
    {
        $user = auth()->user();

        try {
            $test = $this->testService->show($id, $user->id);
            return $this->successResponse(new StudentTestAnswerResource($test));
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
