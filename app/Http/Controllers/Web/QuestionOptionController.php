<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\QuestionOptionRequest;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Services\Web\QuestionOptionService;

class QuestionOptionController extends Controller
{
    public function __construct(private readonly QuestionOptionService $optionService) {}

    public function index(Question $question)
    {
        $options = $this->optionService->getAll($question);
        return view('admin.pages.options.index', compact('question', 'options'));
    }

    public function create(Question $question)
    {
        return view('admin.pages.options.create', compact('question'));
    }

    public function store(QuestionOptionRequest $request, Question $question)
    {
        $this->optionService->store($question, $request->validated());
        return redirect()->route('options.index', $question->id)->with('Add', 'Option created successfully.');
    }

    public function edit(Question $question, QuestionOption $option)
    {
        return view('admin.pages.options.edit', compact('question', 'option'));
    }

    public function update(QuestionOptionRequest $request, QuestionOption $option)
    {
        $this->optionService->update($option, $request->validated());
        return redirect()->route('options.index', $option->question_id)->with('edit', 'Option updated successfully.');
    }

    public function destroy(Question $question, QuestionOption $option)
    {
        $this->optionService->delete($option);
        return redirect()->route('options.index', $question->id)->with('delete', 'Option deleted successfully.');
    }
}
