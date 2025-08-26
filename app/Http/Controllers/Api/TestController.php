<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StudentTestAnswerRequest;
use App\Http\Resources\Api\StudentTestAnswerResource;
use App\Http\Resources\Api\TestQuestionResource;
use App\Models\StudentTestAnswer;
use App\Models\Test;
use App\Models\TestQuestion;
use App\Services\Api\TestService;
use Illuminate\Support\Facades\Auth;

class TestController extends Controller
{

    public function __construct(private readonly TestService $testService) {}


    public function submitTestAnswers(StudentTestAnswerRequest $request, $testId)
    {
        $data = $request->validated();
        return $this->testService->submitTestAnswers($data['answers'], $testId);
    }



    // عرض إجابات الطالب مع الدرجة
    public function studentAnswers($testId)
    {
        $userId = Auth::id();

        $answers = StudentTestAnswer::with(['testQuestion.question', 'option'])
            ->whereHas('testQuestion', function ($q) use ($testId) {
                $q->where('test_id', $testId);
            })
            ->where('user_id', $userId)
            ->get();

        return StudentTestAnswerResource::collection($answers);
    }


    public function testQuestions($id)
    {
        $exam = Test::with(['tests.question.answers'])
            ->where('status', 1)
            ->findOrFail($id);

        return new TestQuestionResource($exam);
    }


    public function singleQuestion($testQuestionId)
    {
        $question = TestQuestion::with('question', 'studentAnswers')
            ->findOrFail($testQuestionId);
        return new TestQuestionResource($question);
    }
}
