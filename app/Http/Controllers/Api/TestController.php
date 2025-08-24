<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StudentTestAnswerRequest;
use App\Http\Resources\Api\StudentTestAnswerResource;
use App\Http\Resources\Api\TestQuestionResource;
use App\Models\StudentTestAnswer;
use App\Models\TestQuestion;
use Illuminate\Support\Facades\Auth;

class TestController extends Controller
{
    public function submitAnswer(StudentTestAnswerRequest $request, $testQuestionId)
    {
        $testQuestion = TestQuestion::findOrFail($testQuestionId);
        $data = $request->validated();
        $data['test_question_id'] = $testQuestionId;
        $data['user_id'] = auth()->id();
        $data['question_id'] = $testQuestion->question_id;
        $answer = StudentTestAnswer::updateOrCreate(
            ['test_question_id' => $testQuestionId, 'user_id' => auth()->id()],
            $data
        );

        return new StudentTestAnswerResource($answer);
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


    public function testQuestions($testId)
    {
        $questions = TestQuestion::with('question', 'studentAnswers')
            ->where('test_id', $testId)
            ->get();

        return TestQuestionResource::collection($questions);
    }

    public function singleQuestion($testQuestionId)
    {
        $question = TestQuestion::with('question', 'studentAnswers')
            ->findOrFail($testQuestionId);

        return new TestQuestionResource($question);
    }
}
