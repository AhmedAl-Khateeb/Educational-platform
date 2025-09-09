<?php

namespace App\Http\Controllers\Api;

use App\Enums\AuthTypeEnum;
use App\Enums\PackagesTypeEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\SubScriptionCourseRequest;
use App\Http\Resources\Api\CourseResource;
use App\Models\Admin;
use App\Notifications\DashboardNotification;
use App\Services\Api\CourseService;
use App\Traits\HttpResponse;

class CourseController extends Controller
{
    use HttpResponse;

    public function __construct(private readonly CourseService $courseService) {}


    public function allCourses()
    {
        $courses = $this->courseService->allCourses();
        // dd($userId);
        return $this->paginatedResponse($courses, CourseResource::class);
    }

    public function index()
    {
        $userId = auth()->id();
        $courses = $this->courseService->index($userId);
        return $this->paginatedResponse($courses, CourseResource::class);
    }


    public function show($id)
    {
        $user = auth()->user();
        $course = $this->courseService->show($id, $user->id);
        return $this->successResponse(new CourseResource($course));
    }


    public function subscribe(SubScriptionCourseRequest $request, $courseId = null)
    {
        $user = $request->user();
        if ($user->type === AuthTypeEnum::GUARDIAN) {
            $student = $user->studentChild;
            if (!$student) {
                return response()->json(['message' => 'No student linked'], 404);
            }
            $subscriber = $student;
        } else {
            $subscriber = $user;
        }
        $data = $request->validated();

        $result = $this->courseService->subscribe(
            $subscriber->id,
            $courseId,
            $data['package_id'],
            $data['lesson_id'] ?? null,
            $data['month'] ?? null,
            $data['semester'] ?? null
        );

        if (!$result['success']) {
            return response()->json(['message' => $result['message']], 400);
        }

        $subscription = $result['subscription'];
        $packageLabel = PackagesTypeEnum::getLabel($subscription->package_id ?? 0);

        // ✅ إشعار للأدمن
        $admins = Admin::all();
        foreach ($admins as $admin) {
            $admin->notify(new DashboardNotification(
                "يوجد اشتراك جديد للطالب: {$subscriber->name}" .
                    ($user->type === AuthTypeEnum::GUARDIAN ? " (ولي الأمر: {$user->name})" : "") .
                    " - نوع الاشتراك: {$packageLabel}"
            ));
        }

        return response()->json([
            'message' => 'تم إنشاء الاشتراك بنجاح وهو في انتظار موافقة الأدمن',
            'package' => PackagesTypeEnum::getLabel($subscription->package_id),
        ], 201);
    }
}
