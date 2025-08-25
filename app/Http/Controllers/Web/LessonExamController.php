<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\TestRequest;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\Test;
use App\Models\TestQuestion;
use Illuminate\Http\Request;

class LessonExamController extends Controller
{

    public function index(Request $request)
    {
        $search = $request->input('search');

        $exams = Test::with('lesson', 'lesson.course', 'tests.question')
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10);
        return view('admin.pages.exams.index', compact('exams'));
    }


    public function create()
    {
        $lessons = Lesson::all();
        $questions = Question::all();
        return view('admin.pages.exams.create', compact('lessons', 'questions'));
    }


    public function store(TestRequest $request)
    {
        $exam = Test::create([
            'name' => $request->name,
            'lesson_id' => $request->lesson_id,
            'degree' => $request->degree,
            'status' => 1,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
        ]);

        if ($request->question_ids) {
            foreach ($request->question_ids as $qId) {
                TestQuestion::create([
                    'test_id' => $exam->id,
                    'question_id' => $qId,
                ]);
            }
        }

        if ($request->new_questions) {
            foreach ($request->new_questions as $newQ) {
                $question = Question::create([
                    'question' => $newQ['question'],
                    'format' => $newQ['format'],
                    'lesson_id' => $request->lesson_id,
                    'status' => 1,
                ]);

                TestQuestion::create([
                    'test_id' => $exam->id,
                    'question_id' => $question->id,
                ]);
            }
        }

        return redirect()->route('exam.index')->with('Add', __('dashboard.Exam Added Successfully'));
    }


    public function edit($id)
    {
        $exam = Test::with(['lesson', 'tests.question'])->findOrFail($id);
        $lessons = Lesson::all();
        $questions = Question::all();
        return view('admin.pages.exams.update', compact('exam', 'lessons', 'questions'));
    }

    public function update(TestRequest $request, $id)
    {
        // dd($request->all());

        $exam = Test::findOrFail($id);

        $exam->update([
            'name' => $request->name,
            'lesson_id' => $request->lesson_id,
            'degree' => $request->degree,
            'status' => 1,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
        ]);

        $exam->tests()->delete();

        if ($request->question_ids) {
            foreach ($request->question_ids as $qId) {
                TestQuestion::create([
                    'test_id' => $exam->id,
                    'question_id' => $qId,
                ]);
            }
        }

        if ($request->new_questions) {
            foreach ($request->new_questions as $newQ) {
                $question = Question::create([
                    'question' => $newQ['question'],
                    'format' => $newQ['format'],
                    'lesson_id' => $request->lesson_id,
                    'status' => 1,
                ]);

                TestQuestion::create([
                    'test_id' => $exam->id,
                    'question_id' => $question->id,
                ]);
            }
        }

        return redirect()->route('exam.index')->with('edit', __('dashboard.Exam Updated Successfully'));
    }

    public function show($id)
    {
        $exam = Test::with(['lesson', 'tests.question'])->findOrFail($id);
        return view('admin.pages.exams.show', compact('exam'));
    }

    public function destroy($id)
    {
        $test = Test::findOrFail($id);
        $test->delete();
        return redirect()->route('exam.index')->with('delete', __('dashboard.Exam Deleted Successfully'));
    }

    public function toggleStatus(Test $exam)
    {
        $exam->status = !$exam->status;
        $exam->save();
        $exam->tests()->update(['status' => $exam->status]);
        return back()->with('edit', 'Status updated successfully');
    }
}
