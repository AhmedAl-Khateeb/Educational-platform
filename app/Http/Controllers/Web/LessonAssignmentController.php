<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\LessonAssignment;
use Illuminate\Http\Request;

class LessonAssignmentController extends Controller
{
    public function store(Request $request, $lessonId)
    {
        $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
            'deadline' => 'nullable|date'
        ]);

        LessonAssignment::create([
            'lesson_id' => $lessonId,
            'title' => $request->title,
            'description' => $request->description,
            'deadline' => $request->deadline,
        ]);

        return back()->with('success', 'تم إضافة الواجب');
    }
}
