<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use Illuminate\Http\Request;

class LessonExamController extends Controller
{
    public function create(Lesson $lesson)
    {
        return view('admin.pages.courses.exam.create', compact('lesson'));
    }

    public function store(Request $request, Lesson $lesson)
    {
        $lesson->exams()->create([
            'title' => $request->title,
            'instructions' => $request->instructions ?? null,
        ]);

        return redirect()->route('course.show', $lesson->course_id)->with('success', 'تم إضافة الامتحان');
    }
}
