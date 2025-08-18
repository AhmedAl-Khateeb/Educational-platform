<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\LessonExam;
use Illuminate\Http\Request;

class LessonExamController extends Controller
{
    public function store(Request $request, $lessonId)
    {
        $request->validate([
            'title' => 'required|string',
            'instructions' => 'nullable|string',
        ]);

        LessonExam::create([
            'lesson_id' => $lessonId,
            'title' => $request->title,
            'instructions' => $request->instructions,
        ]);

        return back()->with('success', 'تم إضافة الامتحان');
    }
}
