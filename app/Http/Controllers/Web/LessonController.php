<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;

class LessonController extends Controller
{


    public function index()
    {
        $lessons = Lesson::with('course')->latest()->paginate(10);
        return view('admin.pages.courses.lessons.index', compact('lessons'));
    }

    public function create()
    {
        $courses = Course::all();
        return view('admin.pages.courses.lessons.createLesson', compact('courses'));
    }

    public function store(Request $request)
    {
        $lesson = Lesson::create([
            'course_id' => $request->course_id,
            'video_url' => $request->video_url
        ]);

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $path = $file->store('lessons', 'public');
                $lesson->files()->create(['file_path' => $path]);
            }
        }

        return redirect()->back()->with('Add', 'تم إضافة الدرس والملفات');
    }


    public function edit($id)
    {
        $courses = Course::all();
        $lesson = Lesson::find($id);
        return view('admin.pages.courses.lessons.update', compact('lesson', 'courses'));
    }

    public function update(Request $request, $id)
    {
        $lesson = Lesson::find($id);
        $lesson->update([
            'course_id' => $request->course_id,
            'video_url' => $request->video_url
        ]);

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $path = $file->store('lessons', 'public');
                $lesson->files()->create(['file_path' => $path]);
            }
        }

        return redirect()->route('lesson.index')->with('edit', 'تم التحديث');
    }


    public function destroy($id)
    {
        $lesson = Lesson::find($id);
        $lesson->delete();
        return redirect()->route('lesson.index')->with('delete', 'تم الحذف');
    }
}
