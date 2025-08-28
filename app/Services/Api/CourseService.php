<?php

namespace App\Services\Api;

use App\Enums\PackagesTypeEnum;
use App\Enums\SubScriptionEnum;
use App\Models\Course;
use App\Models\SubScription;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class CourseService
{

    public function allCourses()
    {
        $query = Course::with([
            'lessons.files',
            'lessons.homeworks',
            'lessons.tests',
            'admin',
            'category',
            'comments',
            'ratings'
        ])->where('status', 1);
        $courses = $query->latest()->paginate(10);
        // زيادة المشاهدات لكل كورس
        $courses->getCollection()->each(function ($course) {
            $course->increment('views');
        });
        return $courses;
    }


    public function index($userId = null)
    {
        $query = Course::with([
            'lessons.files',
            'lessons.homeworks',
            'lessons.tests',
            'admin',
            'category',
            'comments',
            'ratings'
        ])->where('status', 1);

        if ($userId) {
            $user = User::findOrFail($userId);

            Log::channel('stack')->info("User Debug", [
                'id' => $user->id,
                'grade_id' => $user->grade_id,
                'section_id' => $user->section_id
            ]);

            // هنا بقى الفلترة
            $query->where('grade_id', $user->grade_id)
                ->where('section_id', $user->section_id);
        }

        $courses = $query->latest()->paginate(10);

        // زيادة المشاهدات لكل كورس
        $courses->getCollection()->each(function ($course) {
            $course->increment('views');
        });

        return $courses;
    }



    public function show($id, $userId = null)
    {
        $query = Course::with([
            'lessons.files',
            'lessons.homeworks',
            'lessons.tests',
            'admin',
            'category',
            'comments',
            'ratings'
        ]);

        if ($userId) {
            $user = User::findOrFail($userId);
            $query->where('grade_id', $user->grade_id)
                ->where('section_id', $user->section_id);
        }

        $course = $query->findOrFail($id);

        $course->increment('views');


        return $course;
    }
    // if ($userId) {
    //     $subscription = SubScription::where('user_id', $userId)
    //         ->where('status', SubScriptionEnum::ACTIVE)
    //         ->where(function ($q) use ($id) {
    //             $q->where('course_id', $id)
    //                 ->orWhereNull('course_id');
    //         })->where('status', true)
    //         ->first();

    //     // if (!$subscription) {
    //     //     throw new \Illuminate\Auth\Access\AuthorizationException(
    //     //         'You must have an active subscription to access this course.'
    //     //     );
    //     // }
    // }


    public function subscribe($userId, $courseId, $packageId, $sessions = null)
    {
        // ✅ إلغاء أي اشتراك قديم للمستخدم
        \App\Models\SubScription::where('user_id', $userId)
            ->whereIn('status', [\App\Enums\SubScriptionEnum::ACTIVE, \App\Enums\SubScriptionEnum::PENDING])
            ->update(['status' => \App\Enums\SubScriptionEnum::CANCELED]);

        if ($packageId == PackagesTypeEnum::SECTION) {
            if (!$sessions || $sessions < 1) {
                return [
                    'success' => false,
                    'message' => __('dashboard.Please provide valid number of sessions'),
                ];
            }

            $subscription = SubScription::create([
                'user_id' => $userId,
                'course_id' => $courseId,
                'status' => SubScriptionEnum::PENDING,
                'package_id' => $packageId,
                'start_date' => now(),
                'remaining_sessions' => $sessions,
            ]);
        } else {
            $endDate = now();
            if ($packageId == PackagesTypeEnum::MONTHLY) {
                $endDate = now()->addMonth();
            } elseif ($packageId == PackagesTypeEnum::TERM) {
                $endDate = now()->addMonths(3);
            }

            $subscription = SubScription::create([
                'user_id' => $userId,
                'course_id' => null,
                'status' => SubScriptionEnum::PENDING,
                'package_id' => $packageId,
                'start_date' => now(),
                'end_date' => $endDate,
            ]);
        }

        return [
            'success' => true,
            'message' => __('dashboard.Subscription is pending approval by admin'),
            'subscription' => $subscription,
        ];
    }
}
