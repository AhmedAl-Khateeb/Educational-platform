<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\HomeworkRequest;
use App\Models\Homework;
use App\Models\HomeworkQuestion;
use App\Models\Lesson;
use App\Models\Question;
use App\Services\Web\QuestionService;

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
            'name'      => $request->name,
            'lesson_id' => $request->lesson_id,
            'degree'    => $request->degree,
            'status'    => 1,
            'dateline'  => $request->dateline,
            'description' => $request->description ?? null,
        ]);

        // حفظ أسئلة مختارة من البنك
        if ($request->has('question_ids')) {
            foreach ($request->question_ids as $id) {
                HomeworkQuestion::create([
                    'homework_id' => $homework->id,
                    'question_id' => $id,
                    'status'      => 1,
                ]);
            }
        }

        // حفظ أسئلة جديدة باستخدام QuestionService
        if ($request->has('new_questions')) {
            foreach ($request->new_questions as $newQ) {
                $newQ['lesson_id'] = $request->lesson_id;
                $newQ['bank']      = 0; // سؤال خاص بالواجب

                // ✅ معالجة الـ MCQ
                if ($newQ['format'] == \App\Enums\FormatQuestionEnum::MCQ && !empty($newQ['options'])) {
                    $options = [];
                    foreach ($newQ['options'] as $i => $optText) {
                        $options[] = [
                            'text'       => $optText,
                            'is_correct' => in_array($i, $newQ['correct'] ?? []) ? 1 : 0,
                        ];
                    }
                    $newQ['options'] = $options;
                }

                // ✅ معالجة الـ MATCHING
                if ($newQ['format'] == \App\Enums\FormatQuestionEnum::MATCHING && !empty($newQ['pairs_left'])) {
                    $pairs = [];
                    foreach ($newQ['pairs_left'] as $i => $left) {
                        $pairs[] = [
                            'left'  => $left,
                            'right' => $newQ['pairs_right'][$i] ?? '',
                        ];
                    }
                    $newQ['pairs'] = $pairs;
                }

                // استدعاء السيرفيس (هيسيف السؤال + الإجابات)
                $question = $this->questionService->store($newQ);

                HomeworkQuestion::create([
                    'homework_id' => $homework->id,
                    'question_id' => $question->id,
                    'status'      => 1,
                ]);
            }
        }

        return redirect()->route('homeworks.index')->with('Add', 'تم انشاء الواجب بنجاح');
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

        // تحديث بيانات الواجب
        $homework->update([
            'name'      => $request->name,
            'lesson_id' => $request->lesson_id,
            'degree'    => $request->degree,
            'status'    => 1,
            'dateline'  => $request->dateline,
            'description' => $request->description ?? null,
        ]);

        // تحديث الأسئلة القديمة
        if ($request->has('old_questions')) {
            foreach ($request->old_questions as $oldQ) {
                if (!empty($oldQ['id'])) {
                    $question = $this->questionService->update(
                        \App\Models\Question::find($oldQ['id']),
                        $oldQ
                    );

                    // ربط السؤال بالواجب إن لم يكن موجودًا مسبقًا
                    HomeworkQuestion::updateOrCreate(
                        [
                            'homework_id' => $homework->id,
                            'question_id' => $question->id,
                        ],
                        ['status' => 1]
                    );
                }
            }
        }

        // إضافة/تحديث الأسئلة الجديدة
        if ($request->has('new_questions')) {
            foreach ($request->new_questions as $newQ) {
                $newQ['lesson_id'] = $request->lesson_id;
                $newQ['bank']      = 0; // سؤال خاص بالواجب

                if (!empty($newQ['id'])) {
                    // سؤال موجود → تحديثه
                    $question = $this->questionService->update(
                        \App\Models\Question::find($newQ['id']),
                        $newQ
                    );
                } else {
                    // سؤال جديد → إضافته
                    $question = $this->questionService->store($newQ);
                }

                // ربط السؤال بالواجب
                HomeworkQuestion::updateOrCreate(
                    [
                        'homework_id' => $homework->id,
                        'question_id' => $question->id,
                    ],
                    ['status' => 1]
                );
            }
        }

        // ربط الأسئلة المختارة من البنك
        if ($request->has('question_ids')) {
            foreach ($request->question_ids as $qid) {
                HomeworkQuestion::updateOrCreate(
                    [
                        'homework_id' => $homework->id,
                        'question_id' => $qid,
                    ],
                    ['status' => 1]
                );
            }
        }

        return redirect()->route('homeworks.index')->with('edit', 'تم تحديث الواجب بنجاح');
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
}
