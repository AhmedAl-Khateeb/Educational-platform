<?php

namespace App\Http\Controllers\Web;

use App\Enums\AuthTypeEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\HomeworkRequest;
use App\Models\Homework;
use App\Models\HomeworkQuestion;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\StudentHomeworkAnswer;
use App\Models\StudentTestAnswer;
use App\Models\Test;
use App\Models\User;
use App\Services\Web\QuestionService;
use Illuminate\Support\Facades\Mail;

class HomeworkController extends Controller
{
    private QuestionService $questionService;

    public function __construct(QuestionService $questionService)
    {
        $this->questionService = $questionService;
    }


    public function index()
    {
        $homeworks = Homework::with(['lesson', 'homeworkQuestions.question'])->latest()->paginate(10);
        return view('admin.pages.homeworks.index', compact('homeworks'));
    }

    public function show($id)
    {
        $homework = Homework::with(['lesson', 'homeworkQuestions.question'])->findOrFail($id);
        return view('admin.pages.homeworks.show', compact('homework'));
    }


    public function create()
    {
        $lessons = Lesson::with('course')->get();
        $questions = Question::all();
        return view('admin.pages.homeworks.create', compact('lessons', 'questions'));
    }


    public function store(HomeworkRequest $request)
    {
        // إنشاء الواجب
        $homework = Homework::create([
            'name'        => $request->name,
            'lesson_id'   => $request->lesson_id,
            'degree'      => $request->degree,
            'status'      => 1,
            'dateline'    => $request->dateline,
            'description' => $request->description ?? null,
        ]);

        // أسئلة من البنك
        if ($request->has('question_ids')) {
            foreach ($request->question_ids as $id) {
                HomeworkQuestion::create([
                    'homework_id' => $homework->id,
                    'question_id' => $id,
                    'status'      => 1,
                ]);
            }
        }

        // أسئلة جديدة
        if ($request->has('new_questions')) {
            foreach ($request->new_questions as $newQ) {
                $newQ['lesson_id'] = $request->lesson_id;
                $newQ['bank'] = 0;

                // MCQ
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

                // MATCHING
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

                // TRUE/FALSE
                if ($newQ['format'] == \App\Enums\FormatQuestionEnum::TRUE_FALSE->value) {
                    $newQ['answers'] = [
                        ['text' => $newQ['answer'] ?? 'true']
                    ];
                }

                // إنشاء السؤال مع الإجابات
                $question = $this->questionService->store($newQ);

                // ربط السؤال بالواجب
                HomeworkQuestion::create([
                    'homework_id' => $homework->id,
                    'question_id' => $question->id,
                    'status'      => 1,
                ]);
            }
        }

        return redirect()->route('homeworks.index')->with('Add', __('dashboard.Homework Added Successfully'));
    }



    public function edit($id)
    {
        $homework = Homework::with(['lesson', 'homeworkQuestions.question'])->findOrFail($id);
        $lessons = Lesson::with('course')->get();
        $questions = Question::all();
        $allQuestions = Question::all();
        return view('admin.pages.homeworks.update', compact('homework', 'lessons', 'questions', 'allQuestions'));
    }


    public function update(HomeworkRequest $request, $id)
    {
        $homework = Homework::findOrFail($id);

        $homework->update([
            'name'        => $request->name,
            'lesson_id'   => $request->lesson_id,
            'degree'      => $request->degree,
            'status'      => 1,
            'dateline'    => $request->dateline,
            'description' => $request->description ?? null,
        ]);

        // IDs الأسئلة القديمة الموجودة بالفورم
        $oldIds = collect($request->old_questions)->pluck('id')->filter()->toArray();

        // حذف أي سؤال مربوط بالواجب ومش موجود في الفورم
        $homework->homeworkQuestions()
            ->whereNotIn('question_id', $oldIds)
            ->delete();

        // تحديث أسئلة قديمة
        if ($request->has('old_questions')) {
            foreach ($request->old_questions as $oldQ) {
                $question = Question::find($oldQ['id'] ?? null);
                if (!$question) continue;

                // تحويل خيارات MCQ و MATCHING إلى answers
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

                // تحديث السؤال مع الإجابات
                $this->questionService->update($question, $oldQ);

                // تأكد من وجود العلاقة مع الواجب
                $homework->homeworkQuestions()->updateOrCreate(
                    ['homework_id' => $homework->id, 'question_id' => $question->id],
                    ['status' => 1]
                );
            }
        }

        // إضافة أسئلة جديدة
        if ($request->has('new_questions')) {
            foreach ($request->new_questions as $newQ) {
                $newQ['lesson_id'] = $request->lesson_id;
                $newQ['bank'] = 0;

                // تحويل خيارات MCQ و MATCHING إلى answers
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

                // إنشاء السؤال الجديد
                $question = $this->questionService->store($newQ);

                // ربط السؤال بالواجب
                $homework->homeworkQuestions()->create([
                    'question_id' => $question->id,
                    'status' => 1,
                ]);
            }
        }

        // ربط أسئلة من بنك الأسئلة
        if ($request->has('question_ids')) {
            foreach ($request->question_ids as $qId) {
                $homework->homeworkQuestions()->updateOrCreate(
                    ['homework_id' => $homework->id, 'question_id' => $qId],
                    ['status' => 1]
                );
            }
        }

        return redirect()->route('homeworks.index')->with('edit', __('dashboard.Homework updated successfully'));
    }






    public function destroy($id)
    {
        $homework = Homework::findOrFail($id);
        $homework->delete();
        return redirect()->route('homeworks.index')->with('delete', 'تم حذف الواجب بنجاح');
    }



    public function toggleStatus(Homework $homework)
    {
        $homework->status = !$homework->status;
        $homework->save();
        $homework->homeworkQuestions()->update(['status' => $homework->status]);

        return back()->with('edit', 'Status updated successfully');
    }

    public function firstYearOfMiddleSchool()
    {
        // الصفوف الإعدادية
        $studentsFirst = StudentHomeworkAnswer::with('user')
            ->whereHas('user', fn($q) => $q->where('grade_id', 1)->where('section_id', 1))
            ->groupBy('student_homework_answers.user_id')
            ->select('user_id')
            ->paginate(10, ['user_id']);
        return view('admin.pages.studentAnswerhomeworks.firstYearOfMiddleSchool', compact('studentsFirst'));
    }

    public function secondYearOfMiddleSchool()
    {
        // الصفوف الإعدادية
        $studentsSecond = StudentHomeworkAnswer::with('user')
            ->whereHas('user', fn($q) => $q->where('grade_id', 1)->where('section_id', 2))
            ->select('user_id')
            ->groupBy('student_homework_answers.user_id')
            ->paginate(10, ['*'], 'second_page');
        return view('admin.pages.studentAnswerhomeworks.secondYearOfMiddleSchool', compact('studentsSecond'));
    }

    public function thirdYearOfMiddleSchool()
    {
        $studentsThird = StudentHomeworkAnswer::with('user')
            ->whereHas('user', fn($q) => $q->where('grade_id', 1)->where('section_id', 3))
            ->select('user_id')
            ->groupBy('student_homework_answers.user_id')
            ->paginate(10, ['*'], 'third_page');
        return view('admin.pages.studentAnswerhomeworks.thirdYearOfMiddleSchoolSchedule', compact('studentsThird'));
    }

    public function firstSecondaryGradeSchedule()
    {
        // الصفوف الثانوية
        $studentsFirstSecondary = StudentHomeworkAnswer::with('user')
            ->whereHas('user', fn($q) => $q->where('grade_id', 2)->where('section_id', 4))
            ->select('user_id')
            ->groupBy('student_homework_answers.user_id')
            ->paginate(10, ['*'], 'first_sec_page');
        return view('admin.pages.studentAnswerhomeworks.firstSecondaryGradeSchedule', compact('studentsFirstSecondary'));
    }

    public function secondSecondaryGradeSchedule()
    {
        $studentsSecondSecondary = StudentHomeworkAnswer::with('user')
            ->whereHas('user', fn($q) => $q->where('grade_id', 2)->where('section_id', 5))
            ->select('user_id')
            ->groupBy('student_homework_answers.user_id')
            ->paginate(10, ['*'], 'second_sec_page');
        return view('admin.pages.studentAnswerhomeworks.secondSecondaryGradeSchedule', compact('studentsSecondSecondary'));
    }

    public function thirdSecondaryGradeSchedule()
    {
        $studentsThirdSecondary = StudentHomeworkAnswer::with('user')
            ->whereHas('user', fn($q) => $q->where('grade_id', 2)->where('section_id', 6))
            ->select('user_id')
            ->groupBy('student_homework_answers.user_id')
            ->paginate(10, ['*'], 'third_sec_page');
        return view('admin.pages.studentAnswerhomeworks.thirdSecondaryGradeSchedule', compact('studentsThirdSecondary'));
    }



    public function homeworkAnswers()
    {
        // الصفوف الإعدادية
        $studentsFirst = StudentHomeworkAnswer::with('user')
            ->whereHas('user', fn($q) => $q->where('grade_id', 1)->where('section_id', 1))
            ->groupBy('student_homework_answers.user_id')
            ->select('user_id')
            ->paginate(10, ['user_id']);

        $studentsSecond = StudentHomeworkAnswer::with('user')
            ->whereHas('user', fn($q) => $q->where('grade_id', 1)->where('section_id', 2))
            ->select('user_id')
            ->groupBy('student_homework_answers.user_id')
            ->paginate(10, ['*'], 'second_page');

        $studentsThird = StudentHomeworkAnswer::with('user')
            ->whereHas('user', fn($q) => $q->where('grade_id', 1)->where('section_id', 3))
            ->select('user_id')
            ->groupBy('student_homework_answers.user_id')
            ->paginate(10, ['*'], 'third_page');

        // الصفوف الثانوية
        $studentsFirstSecondary = StudentHomeworkAnswer::with('user')
            ->whereHas('user', fn($q) => $q->where('grade_id', 2)->where('section_id', 4))
            ->select('user_id')
            ->groupBy('student_homework_answers.user_id')
            ->paginate(10, ['*'], 'first_sec_page');

        $studentsSecondSecondary = StudentHomeworkAnswer::with('user')
            ->whereHas('user', fn($q) => $q->where('grade_id', 2)->where('section_id', 5))
            ->select('user_id')
            ->groupBy('student_homework_answers.user_id')
            ->paginate(10, ['*'], 'second_sec_page');

        $studentsThirdSecondary = StudentHomeworkAnswer::with('user')
            ->whereHas('user', fn($q) => $q->where('grade_id', 2)->where('section_id', 6))
            ->select('user_id')
            ->groupBy('student_homework_answers.user_id')
            ->paginate(10, ['*'], 'third_sec_page');

        return view('admin.pages.studentAnswerhomeworks.show', compact('studentsFirst', 'studentsSecond', 'studentsThird', 'studentsFirstSecondary', 'studentsSecondSecondary', 'studentsThirdSecondary'));
    }


    public function showStudentAnswer($userId)
    {
        $student = User::with([
            'studentHomeworkAnswers.homework.lesson',
            'studentHomeworkAnswers.question.answers',
            'studentHomeworkAnswers.answer'
        ])->findOrFail($userId);

        // تجميع كل الواجبات التي حلها الطالب
        $homeworks = $student->studentHomeworkAnswers
            ->groupBy('homework_id');

        return view('admin.pages.studentAnswerhomeworks.details', compact('student', 'homeworks'));
    }

    public function deleteAllStudentAnswers($userId)
    {
        StudentHomeworkAnswer::where('user_id', $userId)->delete();
        return redirect()->route('homework.studentAnswers')->with('delete', 'تم حذف كل إجابات هذا الطالب بنجاح.');
    }

    public function deleteHomeworkCard($userId, $homeworkId)
    {
        // حذف جميع إجابات الطالب لهذا الواجب فقط
        StudentHomeworkAnswer::where('user_id', $userId)
            ->where('homework_id', $homeworkId)
            ->delete();

        return redirect()->back()->with('delete', 'تم حذف إجابات هذا الواجب للطالب بنجاح.');
    }

    public function report(User $user)
    {
        // 📝 الواجبات التي حلها الطالب فقط
        $homeworks = Homework::whereHas('answers', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })
            ->with(['questions', 'answers' => function ($q) use ($user) {
                $q->where('user_id', $user->id)->with('question.answers');
            }])
            ->get();

        // 📝 الامتحانات التي حلها الطالب فقط
        $tests = Test::whereHas('answers', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })
            ->with(['questions', 'answers' => function ($q) use ($user) {
                $q->where('user_id', $user->id)->with('question.answers');
            }])
            ->get();

        // 👨‍👩‍👦 ولي الأمر
        $guardian = User::where('type', AuthTypeEnum::GUARDIAN)
            ->where('child_code', $user->child_code)
            ->first();


        return view('admin.pages.studentAnswerhomeworks.report', compact('user', 'homeworks', 'tests', 'guardian'));
    }



    public function sendReport(User $student)
    {
        $homeworks = $student->studentHomeworkAnswers()->with('homework', 'question')->get()->groupBy('homework_id');
        $tests = $student->studentTestAnswers()->with('test', 'question')->get()->groupBy('test_id');
        $guardians = User::where('type', AuthTypeEnum::GUARDIAN)
            ->where('child_code', $student->child_code)
            ->get();

        foreach ($guardians as $guardian) {
            Mail::to($guardian->email)->send(new \App\Mail\StudentReportMail($student, $homeworks, $tests));
        }

        return back()->with('Add', 'تم إرسال التقرير إلى ولي الأمر بنجاح ✅');
    }


    public function deleteHomework($studentId, $homeworkId)
    {
        StudentHomeworkAnswer::where('user_id', $studentId)
            ->where('homework_id', $homeworkId)
            ->delete();

        return back()->with('delete', 'تم حذف الواجب بنجاح ✅');
    }

    public function deleteTest($studentId, $testId)
    {
        StudentTestAnswer::where('user_id', $studentId)
            ->where('test_id', $testId)
            ->delete();

        return back()->with('delete', 'تم حذف الامتحان بنجاح ✅');
    }
}
