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
        // dd($request->all());
        $exam = Test::create([
            'name'       => $request->name,
            'lesson_id'  => $request->lesson_id,
            'degree'     => $request->degree,
            'status'     => 1,
            'start_time' => date('Y-m-d H:i:s', strtotime($request->start_time)),
            'end_time'   => date('Y-m-d H:i:s', strtotime($request->end_time)),
            'description' => $request->description ?? null,
        ]);

        // أسئلة من البنك
        if ($request->has('question_ids')) {
            foreach ($request->question_ids as $id) {
                TestQuestion::create([
                    'test_id'     => $exam->id,
                    'question_id' => $id,
                ]);
            }
        }

        // أسئلة جديدة
        if ($request->has('new_questions')) {
            foreach ($request->new_questions as $newQ) {
                $newQ['lesson_id'] = $request->lesson_id;
                $newQ['bank'] = 0;

                // معالجة MCQ
                if ($newQ['format'] == \App\Enums\FormatQuestionEnum::MCQ->value && !empty($newQ['options'])) {
                    $answers = [];
                    foreach ($newQ['options'] as $i => $optText) {
                        $answers[] = [
                            'text' => $optText,
                            'is_correct' => in_array($i, $newQ['correct'] ?? []) ? 1 : 0,
                        ];
                    }
                    $newQ['answers'] = $answers;
                }

                // معالجة MATCHING
                if ($newQ['format'] == \App\Enums\FormatQuestionEnum::MATCHING->value && !empty($newQ['pairs_left'])) {
                    $pairs = [];
                    foreach ($newQ['pairs_left'] as $i => $left) {
                        $pairs[] = [
                            'left' => $left,
                            'right' => $newQ['pairs_right'][$i] ?? '',
                        ];
                    }
                    $newQ['answers'] = $pairs;
                }

                $question = $this->questionService->store($newQ);

                // ربط بالاختبار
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

        $test->update([
            'name'        => $request->name,
            'lesson_id'   => $request->lesson_id,
            'degree'      => $request->degree,
            'start_time' => date('Y-m-d H:i:s', strtotime($request->start_time)),
            'end_time'   => date('Y-m-d H:i:s', strtotime($request->end_time)),
            'description' => $request->description ?? null,
        ]);

        $oldIds = collect($request->old_questions)->pluck('id')->filter()->toArray();
        $test->questions()->whereNotIn('question_id', $oldIds)->delete();

        // تحديث أسئلة قديمة
        if ($request->has('old_questions')) {
            foreach ($request->old_questions as $oldQ) {
                $question = Question::find($oldQ['id'] ?? null);
                if (!$question) continue;

                // تحويل الخيارات الجديدة إلى صيغة answers صحيحة
                if ($oldQ['format'] == \App\Enums\FormatQuestionEnum::MCQ->value && !empty($oldQ['options'])) {
                    $answers = [];
                    foreach ($oldQ['options'] as $i => $optText) {
                        $answers[] = [
                            'text' => $optText,
                            'is_correct' => in_array($i, $oldQ['correct'] ?? []) ? 1 : 0,
                        ];
                    }
                    $oldQ['answers'] = $answers;
                }

                if ($oldQ['format'] == \App\Enums\FormatQuestionEnum::MATCHING->value && !empty($oldQ['pairs_left'])) {
                    $pairs = [];
                    foreach ($oldQ['pairs_left'] as $i => $left) {
                        $pairs[] = [
                            'left' => $left,
                            'right' => $oldQ['pairs_right'][$i] ?? '',
                        ];
                    }
                    $oldQ['answers'] = $pairs;
                }

                $this->questionService->update($question, $oldQ);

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
                $newQ['bank'] = 0;

                if ($newQ['format'] == \App\Enums\FormatQuestionEnum::MCQ->value && !empty($newQ['options'])) {
                    $answers = [];
                    foreach ($newQ['options'] as $i => $optText) {
                        $answers[] = [
                            'text' => $optText,
                            'is_correct' => in_array($i, $newQ['correct'] ?? []) ? 1 : 0,
                        ];
                    }
                    $newQ['answers'] = $answers;
                }

                if ($newQ['format'] == \App\Enums\FormatQuestionEnum::MATCHING->value && !empty($newQ['pairs_left'])) {
                    $pairs = [];
                    foreach ($newQ['pairs_left'] as $i => $left) {
                        $pairs[] = [
                            'left' => $left,
                            'right' => $newQ['pairs_right'][$i] ?? '',
                        ];
                    }
                    $newQ['answers'] = $pairs;
                }

                $question = $this->questionService->store($newQ);

                TestQuestion::create([
                    'test_id'     => $test->id,
                    'question_id' => $question->id,
                    'status'      => 1,
                ]);
            }
        }

        // أسئلة من البنك
        if ($request->has('question_ids')) {
            foreach ($request->question_ids as $qId) {
                TestQuestion::updateOrCreate(
                    ['test_id' => $test->id, 'question_id' => $qId],
                    ['status' => 1]
                );
            }
        }

        return redirect()->route('exam.index')->with('edit', __('dashboard.Test updated successfully'));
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

    public function firstYearOfMiddleSchool()
    {
        $studentsFirst = StudentTestAnswer::with('user')
            ->whereHas('user', fn($q) => $q->where('grade_id', 1)->where('section_id', 1))
            ->select('user_id')
            ->groupBy('user_id')
            ->paginate(10, ['user_id']);
        return view('admin.pages.studentAnswerExams.firstYearOfMiddleSchool', compact('studentsFirst'));
    }

    public function secondYearOfMiddleSchool()
    {
        $studentsSecond = StudentTestAnswer::with('user')
            ->whereHas('user', fn($q) => $q->where('grade_id', 1)->where('section_id', 2))
            ->select('user_id')
            ->groupBy('user_id')
            ->paginate(10, ['*'], 'second_page');
        return view('admin.pages.studentAnswerExams.secondYearOfMiddleSchool', compact('studentsSecond'));
    }

    public function thirdYearOfMiddleSchool()
    {
        $studentsThird = StudentTestAnswer::with('user')
            ->whereHas('user', fn($q) => $q->where('grade_id', 1)->where('section_id', 3))
            ->select('user_id')
            ->groupBy('user_id')
            ->paginate(10, ['*'], 'third_page');
        return view('admin.pages.studentAnswerExams.thirdYearOfMiddleSchoolSchedule', compact('studentsThird'));
    }


    public function firstSecondaryGradeSchedul()
    {
        // الصفوف الثانوية
        $studentsFirstSecondary = StudentTestAnswer::with('user')
            ->whereHas('user', fn($q) => $q->where('grade_id', 2)->where('section_id', 4))
            ->select('user_id')
            ->groupBy('user_id')
            ->paginate(10, ['*'], 'first_sec_page');
        return view('admin.pages.studentAnswerExams.firstSecondaryGradeSchedule', compact('studentsFirstSecondary'));
    }


    public function secondSecondaryGradeSchedul()
    {
        $studentsSecondSecondary = StudentTestAnswer::with('user')
            ->whereHas('user', fn($q) => $q->where('grade_id', 2)->where('section_id', 5))
            ->select('user_id')
            ->groupBy('user_id')
            ->paginate(10, ['*'], 'second_sec_page');
        return view('admin.pages.studentAnswerExams.secondSecondaryGradeSchedule', compact('studentsSecondSecondary'));
    }

    public function thirdSecondaryGradeSchedul()
    {
        $studentsThirdSecondary = StudentTestAnswer::with('user')
            ->whereHas('user', fn($q) => $q->where('grade_id', 2)->where('section_id', 6))
            ->select('user_id')
            ->groupBy('user_id')
            ->paginate(10, ['*'], 'third_sec_page');
        return view('admin.pages.studentAnswerExams.thirdSecondaryGradeSchedule', compact('studentsThirdSecondary'));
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
