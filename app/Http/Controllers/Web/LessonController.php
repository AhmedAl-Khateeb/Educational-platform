<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    public function store(Request $request, $courseId)
    {
        $request->validate([
            'video_url' => 'required|string',
        ]);

        $lesson = Lesson::create([
            'course_id' => $courseId,
            'video_url' => $request->video_url,
        ]);

        return redirect()->route('courses.show', $courseId)
            ->with('success', 'تم إضافة الدرس بنجاح');
    }
}
