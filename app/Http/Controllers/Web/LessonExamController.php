<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\TestRequest;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\StudentTestAnswer;
use App\Models\Test;
use App\Models\TestQuestion;
use App\Models\User;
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

        // تحديث بيانات الاختبار
        $test->update([
            'name'        => $request->name,
            'lesson_id'   => $request->lesson_id,
            'degree'      => $request->degree,
            'start_time'  => $request->start_time,
            'end_time'    => $request->end_time,
            'description' => $request->description ?? null,
        ]);

        // ✅ IDs الأسئلة القديمة
        $oldIds = collect($request->old_questions)->pluck('id')->filter()->toArray();

        // حذف أي سؤال مرتبط بالاختبار ومش موجود في الريكوست
        $test->questions()->whereNotIn('question_id', $oldIds)->delete();

        // تحديث الأسئلة القديمة
        if ($request->has('old_questions')) {
            foreach ($request->old_questions as $oldQ) {
                $question = Question::find($oldQ['id'] ?? null);
                if (!$question) continue;

                $this->questionService->update($question, $oldQ);

                // تأكد من العلاقة بين الاختبار والسؤال
                TestQuestion::updateOrCreate(
                    ['test_id' => $test->id, 'question_id' => $question->id],
                    ['status' => 1]
                );
            }
        }

        // إضافة أسئلة جديدة
        if ($request->has('new_questions')) {
            foreach ($request->new_questions as $newQ) {
                $newQ['lesson_id'] = $request->lesson_id;
                $newQ['bank']      = 0;

                // إنشاء السؤال
                $question = $this->questionService->store($newQ);

                // حفظ الإجابات لكل نوع سؤال
                if (!empty($newQ['answers'])) {
                    switch ($newQ['format']) {
                        case \App\Enums\FormatQuestionEnum::MCQ:
                            foreach ($newQ['answers'] as $ans) {
                                $question->answers()->create([
                                    'answer' => $ans['text'] ?? '',
                                    'is_correct' => $ans['is_correct'] ?? 0,
                                ]);
                            }
                            break;

                        case \App\Enums\FormatQuestionEnum::MATCHING:
                            foreach ($newQ['answers'] as $pair) {
                                $question->answers()->create([
                                    'left' => $pair['left'] ?? '',
                                    'answer' => $pair['right'] ?? '',
                                    'is_correct' => 1,
                                ]);
                            }
                            break;

                        case \App\Enums\FormatQuestionEnum::TRUE_FALSE:
                            $question->answers()->create(['answer' => 'True', 'is_correct' => ($newQ['answer'] ?? 0) == 1 ? 1 : 0]);
                            $question->answers()->create(['answer' => 'False', 'is_correct' => ($newQ['answer'] ?? 0) == 0 ? 1 : 0]);
                            break;
                    }
                }

                // ربط السؤال بالاختبار
                TestQuestion::create([
                    'test_id' => $test->id,
                    'question_id' => $question->id,
                    'status' => 1,
                ]);
            }
        }

        // أسئلة من بنك الأسئلة
        if ($request->has('question_ids')) {
            foreach ($request->question_ids as $qId) {
                TestQuestion::updateOrCreate(
                    ['test_id' => $test->id, 'question_id' => $qId],
                    ['status' => 1]
                );
            }
        }

        return redirect()->route('exam.index')
            ->with('edit', __('dashboard.Test updated successfully'));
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



    // public function examAnswers()
    // {
    //     // الصفوف الإعدادية
    //     $studentsFirst = StudentTestAnswer::with('user')
    //         ->whereHas('user', fn($q) => $q->where('grade_id', 1)->where('section_id', 1))
    //         ->groupBy('student_homework_answers.user_id')
    //         ->select('user_id')
    //         ->paginate(10, ['user_id']);

    //     $studentsSecond = StudentTestAnswer::with('user')
    //         ->whereHas('user', fn($q) => $q->where('grade_id', 1)->where('section_id', 2))
    //         ->select('user_id')
    //         ->groupBy('student_homework_answers.user_id')
    //         ->paginate(10, ['*'], 'second_page');

    //     $studentsThird = StudentTestAnswer::with('user')
    //         ->whereHas('user', fn($q) => $q->where('grade_id', 1)->where('section_id', 3))
    //         ->select('user_id')
    //         ->groupBy('student_homework_answers.user_id')
    //         ->paginate(10, ['*'], 'third_page');

    //     // الصفوف الثانوية
    //     $studentsFirstSecondary = StudentTestAnswer::with('user')
    //         ->whereHas('user', fn($q) => $q->where('grade_id', 2)->where('section_id', 4))
    //         ->select('user_id')
    //         ->groupBy('student_homework_answers.user_id')
    //         ->paginate(10, ['*'], 'first_sec_page');

    //     $studentsSecondSecondary = StudentTestAnswer::with('user')
    //         ->whereHas('user', fn($q) => $q->where('grade_id', 2)->where('section_id', 5))
    //         ->select('user_id')
    //         ->groupBy('student_homework_answers.user_id')
    //         ->paginate(10, ['*'], 'second_sec_page');

    //     $studentsThirdSecondary = StudentTestAnswer::with('user')
    //         ->whereHas('user', fn($q) => $q->where('grade_id', 2)->where('section_id', 6))
    //         ->select('user_id')
    //         ->groupBy('student_homework_answers.user_id')
    //         ->paginate(10, ['*'], 'third_sec_page');

    //     return view('admin.pages.studentAnswerhomeworks.show', compact('studentsFirst', 'studentsSecond', 'studentsThird', 'studentsFirstSecondary', 'studentsSecondSecondary', 'studentsThirdSecondary'));
    // }

    public function examAnswers()
    {
        // الصفوف الإعدادية
        $studentsFirst = StudentTestAnswer::with('user')
            ->whereHas('user', fn($q) => $q->where('grade_id', 1)->where('section_id', 1))
            ->select('user_id')
            ->groupBy('user_id')
            ->paginate(10, ['user_id']);

        $studentsSecond = StudentTestAnswer::with('user')
            ->whereHas('user', fn($q) => $q->where('grade_id', 1)->where('section_id', 2))
            ->select('user_id')
            ->groupBy('user_id')
            ->paginate(10, ['*'], 'second_page');

        $studentsThird = StudentTestAnswer::with('user')
            ->whereHas('user', fn($q) => $q->where('grade_id', 1)->where('section_id', 3))
            ->select('user_id')
            ->groupBy('user_id')
            ->paginate(10, ['*'], 'third_page');

        // الصفوف الثانوية
        $studentsFirstSecondary = StudentTestAnswer::with('user')
            ->whereHas('user', fn($q) => $q->where('grade_id', 2)->where('section_id', 4))
            ->select('user_id')
            ->groupBy('user_id')
            ->paginate(10, ['*'], 'first_sec_page');

        $studentsSecondSecondary = StudentTestAnswer::with('user')
            ->whereHas('user', fn($q) => $q->where('grade_id', 2)->where('section_id', 5))
            ->select('user_id')
            ->groupBy('user_id')
            ->paginate(10, ['*'], 'second_sec_page');

        $studentsThirdSecondary = StudentTestAnswer::with('user')
            ->whereHas('user', fn($q) => $q->where('grade_id', 2)->where('section_id', 6))
            ->select('user_id')
            ->groupBy('user_id')
            ->paginate(10, ['*'], 'third_sec_page');

        return view('admin.pages.studentAnswerExams.show', compact(
            'studentsFirst',
            'studentsSecond',
            'studentsThird',
            'studentsFirstSecondary',
            'studentsSecondSecondary',
            'studentsThirdSecondary'
        ));
    }


    // public function showStudentAnswer($userId)
    // {
    //     $student = User::with([
    //         'studentHomeworkAnswers.homework.lesson',
    //         'studentHomeworkAnswers.question.answers',
    //         'studentHomeworkAnswers.answer'
    //     ])->findOrFail($userId);

    //     // تجميع كل الامتحانات التي حلها الطالب
    //     $homeworks = $student->studentHomeworkAnswers
    //         ->groupBy('homework_id');

    //     return view('admin.pages.studentAnswerhomeworks.details', compact('student', 'homeworks'));
    // }

    public function showstudentAnswer($userId)
    {
        $student = User::with([
            'studentTestAnswers.test.lesson',
            'studentTestAnswers.question.answers',
            'studentTestAnswers.answer'
        ])->findOrFail($userId);

        // تجميع كل الامتحانات اللي الطالب حلها
        $tests = $student->studentTestAnswers->groupBy('test_id');

        return view('admin.pages.studentAnswerExams.details', compact('student', 'tests'));
    }


    public function deleteAllStudentAnswers($userId)
    {
        StudentTestAnswer::where('user_id', $userId)->delete();
        return redirect()->route('exam.studentAnswers')->with('delete', 'تم حذف كل إجابات هذا الطالب بنجاح.');
    }

    public function deleteHomeworkCard($userId, $homeworkId)
    {
        // حذف جميع إجابات الطالب لهذا الواجب فقط
        StudentTestAnswer::where('user_id', $userId)
            ->where('homework_id', $homeworkId)
            ->delete();

        return redirect()->back()->with('delete', 'تم حذف إجابات هذا الامتحان للطالب بنجاح.');
    }
}
