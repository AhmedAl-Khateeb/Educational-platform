<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\QuestionRequest;
use App\Models\Lesson;
use App\Models\Question;
use App\Services\Web\QuestionService;

class QuestionController extends Controller
{
    public function __construct(private readonly QuestionService $questionService) {}

    public function index()
    {
        $questions = $this->questionService->getAll();
        return view('admin.pages.questions.index', compact('questions'));
    }

    public function create()
    {
        $lessons = Lesson::with('course')->get();
        $question = null;
        return view('admin.pages.questions.create', compact('lessons', 'question'));
    }

    public function store(QuestionRequest $request)
    {
        $data = $request->validated();
        $data += $request->only(['options', 'pairs', 'answer', 'answer_text']);
        $this->questionService->store($data);
        return redirect()->route('question.index')
            ->with('Add', __('dashboard.Question created successfully.'));
    }

    public function edit(Question $question)
    {
        $lessons = Lesson::with('course')->get();
        return view('admin.pages.questions.update', compact('question', 'lessons'));
    }

    public function update(QuestionRequest $request, Question $question)
    {
        $data = $request->validated();
        $data += $request->only(['options', 'pairs', 'answer', 'answer_text']);
        $this->questionService->update($question, $data);
        return redirect()->route('question.index')
            ->with('edit', __('dashboard.Question updated successfully.'));
    }

    public function destroy($id)
    {
        Question::findOrFail($id)->delete();
        return redirect()->route('question.index')->with('delete', __('dashboard.Question deleted successfully.'));
    }


    public function toggleStatus(Question $question)
    {
        $question->status = !$question->status;
        $question->save();
        return back()->with('edit', 'Status updated successfully');
    }

    public function toggleBank(Question $question)
    {
        $question->bank = !$question->bank;
        $question->save();
        return back()->with('edit', 'Bank status updated successfully');
    }
}
