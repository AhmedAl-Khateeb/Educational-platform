<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\LessonAssignment;
use App\Models\Question;
use Illuminate\Http\Request;

class LessonAssignmentController extends Controller
{
    public function create(Lesson $lesson)
    {
        $questions = Question::all(); // بنك الأسئلة
        return view('admin.pages.assignments.create', compact('lesson', 'questions'));
    }

    public function store(Request $request, Lesson $lesson)
    {
        $assignment = $lesson->assignments()->create([
            'title' => $request->title,
            'description' => $request->description,
            'deadline' => $request->deadline,
        ]);

        if ($request->questions) {
            $assignment->questions()->attach($request->questions);
        }

        return redirect()->route('course.show', $lesson->course_id)->with('success', 'تم إضافة الواجب');
    }
}
