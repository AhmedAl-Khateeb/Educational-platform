<?php

namespace App\Services\Api;

use App\Enums\PackagesTypeEnum;
use App\Enums\SubScriptionEnum;
use App\Models\Course;
use App\Models\SubScription;

class CourseService
{
    public function index($userId = null)
    {
        $courses = Course::with([
            'category',
            'admin',
            'ratings',
            'grade',
            'section',
            'lessons.files',
            'lessons.homeworks',
            'lessons.tests',
            'subscriptions' => function ($q) {
                $q->where('user_id', auth('sanctum')->id());
            },
        ])->where('status', true)->latest()->paginate(10);

        $courses->getCollection()->each(function ($course) {
            $course->increment('views');
        });

        return $courses;
    }


    public function show($id, $userId = null)
    {
        $course = Course::query()
            ->with([
                'lessons.files',
                'lessons.homeworks',
                'lessons.tests',
                'admin',
                'category',
                'comments',
                'ratings'
            ])
            ->findOrFail($id);

        $course->increment('views');

        if ($userId) {
            $subscription = SubScription::where('user_id', $userId)
                ->where('status', SubScriptionEnum::ACTIVE)
                ->where(function ($q) use ($id) {
                    $q->where('course_id', $id)
                        ->orWhereNull('course_id');
                })->where('status', true)
                ->first();

            // if (!$subscription) {
            //     throw new \Illuminate\Auth\Access\AuthorizationException(
            //         'You must have an active subscription to access this course.'
            //     );
            // }
        }

        return $course;
    }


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
