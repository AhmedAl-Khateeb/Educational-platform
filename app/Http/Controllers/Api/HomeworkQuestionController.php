<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Api\HomeworkQuestionService;
use Illuminate\Http\Request;

class HomeworkQuestionController extends Controller
{
    protected $homeworkQuestionService;

    public function __construct(HomeworkQuestionService $service)
    {
        $this->homeworkQuestionService = $service;
    }

    public function addQuestions(Request $request, $id)
    {
        $request->validate([
            'question_ids' => 'required|array',
            'question_ids.*' => 'exists:questions,id'
        ]);

        return $this->homeworkQuestionService->addQuestions($id, $request->question_ids);
    }
}
