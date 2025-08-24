<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Test;
use App\Models\TestQuestion;
use Illuminate\Http\Request;

class TestController extends Controller
{
    // عرض كل الاختبارات
    public function index()
    {
        $tests = Test::with(['lesson', 'tests.question'])->get();
        return response()->json($tests);
    }

    // إنشاء اختبار جديد
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'lesson_id' => 'required|exists:lessons,id',
        ]);

        $test = Test::create([
            'name' => $request->name,
            'lesson_id' => $request->lesson_id,
        ]);

        return response()->json(['message' => 'Test created', 'test' => $test]);
    }

    // عرض اختبار محدد مع أسئلته
    public function show($id)
    {
        $test = Test::with(['lesson', 'tests.question'])->findOrFail($id);
        return response()->json($test);
    }

    // تحديث اختبار
    public function update(Request $request, $id)
    {
        $test = Test::findOrFail($id);

        $request->validate([
            'name' => 'sometimes|string',
            'lesson_id' => 'sometimes|exists:lessons,id',
        ]);

        $test->update($request->only(['name', 'lesson_id']));
        return response()->json(['message' => 'Test updated', 'test' => $test]);
    }

    // حذف اختبار
    public function destroy($id)
    {
        $test = Test::findOrFail($id);
        $test->delete();
        return response()->json(['message' => 'Test deleted']);
    }

    // إضافة أسئلة للاختبار
    public function addQuestions(Request $request, $id)
    {
        $request->validate([
            'question_ids' => 'required|array',
            'question_ids.*' => 'exists:questions,id',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
        ]);

        foreach ($request->question_ids as $qid) {
            TestQuestion::updateOrCreate(
                ['test_id' => $id, 'question_id' => $qid],
                ['start_time' => $request->start_time, 'end_time' => $request->end_time, 'status' => true]
            );
        }

        return response()->json(['message' => 'Questions added to test']);
    }

    // تفعيل / تعطيل سؤال
    public function toggleQuestionStatus($testQuestionId)
    {
        $testQuestion = TestQuestion::findOrFail($testQuestionId);
        $testQuestion->status = !$testQuestion->status;
        $testQuestion->save();

        return response()->json(['message' => 'Question status updated', 'status' => $testQuestion->status]);
    }
}
