<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StudentAnswerRequest;
use App\Http\Resources\Api\StudentAnswerResource;
use App\Services\Api\StudentAnswerService;
use Illuminate\Http\Request;

class StudentAnswerController extends Controller
{
    protected $studentAnswerService;

    public function __construct(StudentAnswerService $service)
    {
        $this->studentAnswerService = $service;
    }


    public function submitAnswer(StudentAnswerRequest $request, $testId)
    {
        $data = $request->validated();
        return $this->studentAnswerService->submitAnswers($data['answers'], $testId);
    }

    public function studentAnswers(Request $request)
    {
        $userId = $request->user()->id;
        $answers = $this->studentAnswerService->studentAnswers($userId);

        return response()->json(['data' => $answers]);
    }
}
