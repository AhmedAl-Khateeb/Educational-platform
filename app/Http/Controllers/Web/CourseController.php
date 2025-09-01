<?php

namespace App\Http\Controllers\Web;

use App\Enums\SubScriptionEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Web\CourseRequest;
use App\Models\Category;
use App\Models\Course;
use App\Models\Grade;
use App\Models\Section;
use App\Models\SubScription;
use App\Services\Web\CourseService;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    protected $courseService;

    public function __construct(CourseService $courseService)
    {
        $this->courseService = $courseService;
    }

    public function index(Request $request)
    {
        $categories = Category::all();
        $query = Course::with('lessons', 'category', 'grade', 'section');
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name->ar', 'like', "%{$search}%")
                    ->orWhere('name->en', 'like', "%{$search}%");
            });
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        $courses = $query->latest()->paginate(10)->withQueryString();
        return view('admin.pages.courses.index', compact('courses', 'categories'));
    }



    public function create()
    {
        $grades = Grade::all();
        $sections = Section::all();
        $categories = Category::all();
        return view('admin.pages.courses.create', compact('categories', 'grades', 'sections'));
    }

    public function store(CourseRequest $request)
    {
        $data = $request->validated();
        $this->courseService->createCourseWithLessons($data);
        return redirect()->route('course.index')->with('Add', 'تم إنشاء الكورس بنجاح');
    }

    public function show(Course $course)
    {
        $course->load(['lessons.files',  'lessons.homeworks', 'lessons.tests']);
        $comments = $course->comments()->with('user')->paginate(5);

        $ratings = $course->ratings()->with('user')->paginate(5);
        return view('admin.pages.courses.show', compact('course', 'comments', 'ratings'));
    }

    public function edit(Course $course)
    {
        $categories = Category::all();
        $grades = Grade::all();
        $sections = Section::all();
        $course->load('lessons.files'); // لجلب الدروس والملفات
        return view('admin.pages.courses.update', compact('course', 'categories', 'grades', 'sections'));
    }

    public function update(CourseRequest $request, Course $course)
    {
        $data = $request->validated();
        $this->courseService->updateCourseWithLessons($course, $data);
        return redirect()->route('course.index')->with('edit', 'تم تحديث الكورس والدروس بنجاح');
    }


    public function destroy(Course $course)
    {
        $course->delete();
        return redirect()->route('course.index')->with('delete', 'تم حذف الكورس بنجاح');
    }



    public function approveSubscription($subscriptionId)
    {
        $subscription = SubScription::findOrFail($subscriptionId);

        $subscription->update([
            'status' => SubScriptionEnum::ACTIVE,
        ]);

        // تحديث حقل subscriber للـ user
        $user = $subscription->user;
        $user->update(['subscriber' => true]);

        return redirect()->route('course.index')->with('edit', 'تم تحديث الاشتراك  بنجاح');
    }


    public function toggleStatus($id)
    {
        $course = Course::findOrFail($id);
        $course->status = !$course->status;
        $course->save();

        $message = $course->status ? 'تم تفعيل الكورس بنجاح' : 'تم إلغاء تفعيل الكورس بنجاح';
        return redirect()->back()->with('edit', $message);
    }
}
