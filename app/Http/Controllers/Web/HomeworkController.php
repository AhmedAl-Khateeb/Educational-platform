<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\HomeworkRequest;
use App\Models\Homework;
use App\Models\HomeworkQuestion;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\StudentHomeworkAnswer;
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

        $homework->update([
            'name'        => $request->name,
            'lesson_id'   => $request->lesson_id,
            'degree'      => $request->degree,
            'status'      => 1,
            'dateline'    => $request->dateline,
            'description' => $request->description ?? null,
        ]);

        // حذف جميع روابط الواجب السابقة
        $homework->homeworkQuestions()->delete();

        // ✅ حفظ أسئلة مختارة من البنك
        if ($request->has('question_ids')) {
            foreach ($request->question_ids as $qId) {
                HomeworkQuestion::create([
                    'homework_id' => $homework->id,
                    'question_id' => $qId,
                    'status' => 1,
                ]);
            }
        }

        // ✅ تحديث الأسئلة القديمة
        if ($request->has('old_questions')) {
            foreach ($request->old_questions as $oldQ) {
                $question = Question::find($oldQ['id'] ?? null);
                if (!$question) continue;

                $question->update([
                    'question'  => $oldQ['question'],
                    'format'    => $oldQ['format'],
                    'lesson_id' => $request->lesson_id,
                ]);

                // معالجة MCQ
                if ($oldQ['format'] == \App\Enums\FormatQuestionEnum::MCQ && !empty($oldQ['options'])) {
                    $question->answers()->delete();
                    foreach ($oldQ['options'] as $i => $optText) {
                        $question->answers()->create([
                            'answer'     => $optText,
                            'is_correct' => in_array($i, $oldQ['correct'] ?? []) ? 1 : 0,
                            'options'    => null,
                        ]);
                    }
                }

                // معالجة MATCHING
                if ($oldQ['format'] == \App\Enums\FormatQuestionEnum::MATCHING && !empty($oldQ['pairs_left'])) {
                    $question->answers()->delete();
                    foreach ($oldQ['pairs_left'] as $i => $left) {
                        $question->answers()->create([
                            'answer'     => $left,
                            'options'    => $oldQ['pairs_right'][$i] ?? '',
                            'is_correct' => 1,
                        ]);
                    }
                }

                // ربط السؤال بالواجب
                HomeworkQuestion::create([
                    'homework_id' => $homework->id,
                    'question_id' => $question->id,
                    'status' => 1,
                ]);
            }
        }

        // ✅ حفظ أسئلة جديدة
        if ($request->has('new_questions')) {
            foreach ($request->new_questions as $newQ) {
                $newQ['lesson_id'] = $request->lesson_id;
                $newQ['bank']      = 0;

                // معالجة MCQ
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

                // معالجة MATCHING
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

                $question = $this->questionService->store($newQ);

                HomeworkQuestion::create([
                    'homework_id' => $homework->id,
                    'question_id' => $question->id,
                    'status'      => 1,
                ]);
            }
        }

        return redirect()->route('homeworks.index')
            ->with('edit', 'تم تحديث الواجب بنجاح');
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

    public function homeworkAnswers()
    {
        $answers = StudentHomeworkAnswer::with([
            'user',
            'homework.lesson.course',
            'question',
        ])->latest()->paginate(10);

        return view('admin.pages.studentAnswers.show', compact('answers'));
    }

    public function showstudentAnswer($id)
    {
        $answer = StudentHomeworkAnswer::with([
            'user',
            'homework.lesson',
            'question',
            'option',
            'matchingOption',
        ])->findOrFail($id);

        return view('admin.pages.studentAnswers.details', compact('answer'));
    }
}
