<?php

namespace App\Http\Controllers\Api;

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
        // dd($userId);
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
        $request->validated();

        $packageId = $request->package_id;
        $sessions = $request->sessions;

        // إذا الحزمة SECTION → تأكد إن courseId موجود
        if ($packageId == PackagesTypeEnum::SECTION && !$courseId) {
            return response()->json([
                'message' => __('dashboard.Please provide a course ID for SECTION package')
            ], 400);
        }

        $result = $this->courseService->subscribe($user->id, $courseId, $packageId, $sessions);

        if (!$result['success']) {
            return response()->json(['message' => $result['message']], 400);
        }

        $admins = Admin::all();
        foreach ($admins as $admin) {
            $admin->notify(new DashboardNotification("يوجد اشتراك جديد: {$user->name}"));
        }

        return $this->okResponse(
            message: __('dashboard.subscription_created_success')
        );
    }
}
