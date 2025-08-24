<?php

namespace App\Http\Controllers\Web;

use App\Helpers\ImageManger;
use App\Http\Controllers\Controller;
use App\Http\Requests\Web\LessonRequest;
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


    public function store(LessonRequest $request)
    {
        $request->validated();
        $imageManager = new ImageManger();
        $imagePath = $imageManager->uploadImage('lessons', $request->file('image'));
        $lesson = Lesson::create([
            'title' => $request->title,
            'course_id' => $request->course_id,
            'video_url' => $request->video_url,
            'image' => $imagePath,
        ]);

        return redirect()->back()->with('Add', 'تم إضافة الدرس والصورة بنجاح');
    }

    public function show($id)
    {
        $lesson = Lesson::with('files')->findOrFail($id);
        return view('admin.pages.courses.lessons.show', compact('lesson'));
    }

    public function edit($id)
    {
        $courses = Course::all();
        $lesson = Lesson::find($id);
        return view('admin.pages.courses.lessons.update', compact('lesson', 'courses'));
    }


    public function update(LessonRequest $request, $id)
    {
        $request->validated();
        $lesson = Lesson::findOrFail($id);
        $data = [
            'title' => $request->title,
            'course_id' => $request->course_id,
            'video_url' => $request->video_url,
        ];
        $imageManager = new ImageManger();
        if ($request->hasFile('image')) {
            $imageManager->deleteImage($lesson->image);
            $data['image'] = $imageManager->uploadImage('lessons', $request->file('image'));
        }

        $lesson->update($data);
        return redirect()->route('lesson.index')->with('edit', 'تم تحديث الدرس بنجاح');
    }


    public function destroy($id)
    {
        $lesson = Lesson::find($id);
        $lesson->delete();
        return redirect()->route('lesson.index')->with('delete', 'تم الحذف');
    }

    public function toggleStatus($id)
    {
        $lesson = Lesson::findOrFail($id);
        $lesson->status = !$lesson->status; // عكس الحالة الحالية
        $lesson->save();

        $message = $lesson->status ? 'تم تفعيل الدرس بنجاح' : 'تم إلغاء تفعيل الدرس بنجاح';
        return redirect()->back()->with('edit', $message);
    }
}
