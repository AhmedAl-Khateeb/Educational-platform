<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\TestRequest;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\Test;
use App\Models\TestQuestion;
use App\Services\Web\QuestionService;
use Illuminate\Http\Request;

class LessonExamController extends Controller
{

    private QuestionService $questionService;

    public function __construct(QuestionService $questionService)
    {
        $this->questionService = $questionService;
    }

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
        // إنشاء الامتحان
        $exam = Test::create([
            'name'       => $request->name,
            'lesson_id'  => $request->lesson_id,
            'degree'     => $request->degree,
            'status'     => 1,
            'start_time' => $request->start_time,
            'end_time'   => $request->end_time,
            'description' => $request->description ?? null,
        ]);

        // حفظ أسئلة مختارة من البنك
        if ($request->has('question_ids')) {
            foreach ($request->question_ids as $id) {
                TestQuestion::create([
                    'test_id'     => $exam->id,
                    'question_id' => $id,
                ]);
            }
        }

        // حفظ أسئلة جديدة باستخدام QuestionService
        if ($request->has('new_questions')) {
            foreach ($request->new_questions as $newQ) {
                $newQ['lesson_id'] = $request->lesson_id;
                $newQ['bank'] = 0; // سؤال خاص بالامتحان

                // معالجة MCQ
                if ($newQ['format'] == \App\Enums\FormatQuestionEnum::MCQ && !empty($newQ['options'])) {
                    $options = [];
                    foreach ($newQ['options'] as $i => $optText) {
                        $options[] = [
                            'text' => $optText,
                            'is_correct' => in_array($i, $newQ['correct'] ?? []) ? 1 : 0,
                        ];
                    }
                    $newQ['options'] = $options;
                }

                // معالجة MATCHING
                if ($newQ['format'] == \App\Enums\FormatQuestionEnum::MATCHING && !empty($newQ['pairs_left'])) {
                    $pairs = [];
                    foreach ($newQ['pairs_left'] as $i => $left) {
                        $pairs[] = [
                            'left' => $left,
                            'right' => $newQ['pairs_right'][$i] ?? '',
                        ];
                    }
                    $newQ['pairs'] = $pairs;
                }

                // استدعاء QuestionService
                $question = $this->questionService->store($newQ);

                // ربط السؤال بالامتحان
                TestQuestion::create([
                    'test_id'     => $exam->id,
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
        $test = Test::findOrFail($id);

        // تحديث بيانات الامتحان
        $test->update([
            'name'       => $request->name,
            'lesson_id'  => $request->lesson_id,
            'degree'     => $request->degree,
            'start_time' => $request->start_time,
            'end_time'   => $request->end_time,
            'description' => $request->description,
        ]);

        // تحديث الأسئلة القديمة
        if ($request->has('old_questions')) {
            foreach ($request->old_questions as $q) {
                $this->questionService->update($q['id'], $q);
            }
        }

        // إضافة أسئلة جديدة
        if ($request->has('new_questions')) {
            foreach ($request->new_questions as $q) {
                $q['lesson_id'] = $request->lesson_id;
                $q['bank'] = 0;
                $question = $this->questionService->store($q);

                TestQuestion::create([
                    'test_id'     => $test->id,
                    'question_id' => $question->id,
                ]);
            }
        }

        // حذف الأسئلة
        if ($request->has('removed_questions')) {
            foreach ($request->removed_questions as $qid) {
                TestQuestion::where('test_id', $test->id)
                    ->where('question_id', $qid)
                    ->delete();

                $this->questionService->delete($qid);
            }
        }

        return redirect()->route('exam.index')->with('success', __('dashboard.Test updated successfully'));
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
