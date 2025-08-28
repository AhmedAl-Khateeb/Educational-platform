<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StudentAnswerRequest;
use App\Http\Resources\Api\StudentAnswerResource;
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
            // تحقق أولًا إذا الطالب حل الواجب مسبقًا
            if (StudentHomeworkAnswer::where('homework_id', $testId)
                ->where('user_id', $userId)
                ->exists()
            ) {
                return response()->json([
                    'message' => __('dashboard.This homework has already been solved')
                ], 400);
            }

            // إذا لم يحل من قبل، احفظ الإجابات
            $this->studentAnswerService->submitAnswers($data['answers'], $testId, $userId);

            return response()->json([
                'message' => __('dashboard.Answers saved successfully'),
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
