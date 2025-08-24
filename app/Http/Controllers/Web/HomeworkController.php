<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\HomeworkRequest;
use App\Models\Homework;
use App\Models\HomeworkQuestion;
use App\Models\Lesson;
use App\Models\Question;
use Illuminate\Http\Request;

class HomeworkController extends Controller
{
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
            'name' => $request->name,
            'lesson_id' => $request->lesson_id,
            'degree' => $request->degree,
            'status' => 1,
        ]);

        // حفظ أسئلة مختارة من البنك
        if ($request->has('question_ids')) {
            foreach ($request->question_ids as $id) {
                HomeworkQuestion::create([
                    'homework_id' => $homework->id,
                    'question_id' => $id,
                    'status' => 1,
                ]);
            }
        }

        // حفظ أسئلة جديدة
        if ($request->has('new_questions')) {
            foreach ($request->new_questions as $newQ) {
                $question = Question::create([
                    'question' => $newQ['question'],
                    'format' => $newQ['format'],
                    'lesson_id' => $request->lesson_id,
                    'options' => $newQ['options'] ?? null,
                    'answer' => $newQ['answer'] ?? null,
                    'pairs' => isset($newQ['pairs_left'], $newQ['pairs_right'])
                        ? array_map(null, $newQ['pairs_left'], $newQ['pairs_right'])
                        : null,
                ]);

                HomeworkQuestion::create([
                    'homework_id' => $homework->id,
                    'question_id' => $question->id,
                    'status' => 1,
                ]);
            }
        }

        return redirect()->route('homeworks.index')->with('success', 'تم انشاء الواجب بنجاح');
    }

    public function edit($id)
    {
        $homework = Homework::with(['lesson', 'homeworkQuestions.question'])->findOrFail($id);
        $lessons = Lesson::with('course')->get();
        $questions = Question::all();
        return view('admin.pages.homeworks.update', compact('homework', 'lessons', 'questions'));
    }


    public function update(HomeworkRequest $request, $id)
    {
        $homework = Homework::findOrFail($id);

        $homework->update([
            'name' => $request->name,
            'lesson_id' => $request->lesson_id,
            'degree' => $request->degree,
            'status' => 1,
        ]);

        $homework->homeworkQuestions()->delete();

        if ($request->has('question_ids')) {
            foreach ($request->question_ids as $qid) {
                HomeworkQuestion::create([
                    'homework_id' => $homework->id,
                    'question_id' => $qid,
                    'status' => 1,
                ]);
            }
        }

        if ($request->has('new_questions')) {
            foreach ($request->new_questions as $newQ) {
                $question = Question::create([
                    'question' => $newQ['question'],
                    'format' => $newQ['format'],
                    'lesson_id' => $request->lesson_id,
                    'options' => $newQ['options'] ?? null,
                    'answer' => $newQ['answer'] ?? null,
                    'pairs' => isset($newQ['pairs_left'], $newQ['pairs_right'])
                        ? array_map(null, $newQ['pairs_left'], $newQ['pairs_right'])
                        : null,
                ]);

                HomeworkQuestion::create([
                    'homework_id' => $homework->id,
                    'question_id' => $question->id,
                    'status' => 1,
                ]);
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
