<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\CourseRequest;
use App\Models\Cource;
use App\Services\Web\CourseService;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    protected $courseService;

    public function __construct(CourseService $courseService)
    {
        $this->courseService = $courseService;
    }

    # عرض كل الكورسات
    public function index()
    {
        $courses = Cource::with('lessons')->latest()->paginate(10);
        return view('admin.pages.courses.index', compact('courses'));
    }

    # صفحة إنشاء كورس
    public function create()
    {
        return view('admin.pages.courses.create');
    }

    # تخزين كورس جديد
    public function store(CourseRequest $request)
    {
        $data = $request->validate();
        $this->courseService->createCourseWithLessons($data);
        return redirect()->route('course.index')->with('success', 'تم إنشاء الكورس بنجاح');
    }

    # عرض تفاصيل كورس واحد
    public function show(Cource $course)
    {
        $course->load(['lessons.files', 'lessons.exams', 'lessons.assignments']);
        return view('admin.pages.courses.show', compact('course'));
    }

    # صفحة تعديل كورس
    public function edit(Cource $course)
    {
        return view('admin.pages.courses.update', compact('course'));
    }

    # تحديث كورس
    public function update(CourseRequest $request, Cource $course)
    {
        $data = $request->validate();
        $course->update($data);
        return redirect()->route('course.index')->with('success', 'تم تعديل الكورس بنجاح');
    }

    # حذف كورس
    public function destroy(Cource $course)
    {
        $course->delete();
        return redirect()->route('course.index')->with('success', 'تم حذف الكورس بنجاح');
    }
}
