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
    { //شغاله بدون فلتر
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
        ])->where('status', 1);

        // فلترة حسب grade و section
        if ($userId) {
            $user = User::findOrFail($userId);
            $query->where('grade_id', $user->grade_id)
                ->where('section_id', $user->section_id);
        }

        $course = $query->findOrFail($id);
        $course->increment('views');

        if ($userId) {
            // تحقق من الاشتراك النشط
            $subscription = SubScription::where('user_id', $userId)
                ->where('status', SubScriptionEnum::ACTIVE)
                ->where(function ($q) use ($id) {
                    $q->where('course_id', $id)
                        ->orWhereNull('course_id');
                })->first();

            if (!$subscription) {
                throw new \Illuminate\Auth\Access\AuthorizationException(
                    'You must have an active subscription to access this course.'
                );
            }

            // حسب نوع الاشتراك
            switch ($subscription->package_id) {
                case PackagesTypeEnum::SECTION->value:
                    // إذا كانت باقة الحصة، يشوف الدرس المحدد فقط
                    $lessonIds = $subscription->lesson_id ? [$subscription->lesson_id] : [];
                    $course->lessons = $course->lessons->whereIn('id', $lessonIds);
                    break;

                case PackagesTypeEnum::MONTHLY->value:
                case PackagesTypeEnum::TERM->value:
                    // باقة شهرية أو ترم: يشوف كل الدروس
                    break;

                default:
                    throw new \Illuminate\Auth\Access\AuthorizationException(
                        'Invalid subscription type.'
                    );
            }
        }

        return $course;
    }


    public function subscribe($userId, $courseId, $packageId, $lessonId = null, $month = null, $semester = null)
    {
        // ✅ انهي الاشتراكات القديمة
        SubScription::where('user_id', $userId)
            ->whereIn('status', [SubScriptionEnum::ACTIVE, SubScriptionEnum::PENDING])
            ->update(['status' => SubScriptionEnum::EXPIRED]);

        // ✅ سيكشن
        if ($packageId == PackagesTypeEnum::SECTION->value) {
            if (!$lessonId) {
                return ['success' => false, 'message' => 'لازم تبعت lesson_id لو نوع الباقة سيكشن'];
            }

            $subscription = SubScription::create([
                'user_id'    => $userId,
                'lesson_id'  => $lessonId,
                'package_id' => $packageId,
                'status'     => SubScriptionEnum::PENDING,
                'start_date' => now(),
                'end_date'   => now()->endOfDay(),
            ]);

            return ['success' => true, 'subscription' => $subscription];
        }

        // ✅ شهري
        if ($packageId == PackagesTypeEnum::MONTHLY->value) {
            if (!$month) {
                return ['success' => false, 'message' => 'لازم تبعت رقم الشهر'];
            }

            $endDate = now()->addMonth();

            $subscription = SubScription::create([
                'user_id'    => $userId,
                'package_id' => $packageId,
                'status'     => SubScriptionEnum::PENDING,
                'start_date' => now(),
                'end_date'   => $endDate,
                'month'      => $month, // ✅ نخزن رقم الشهر
            ]);

            return ['success' => true, 'subscription' => $subscription];
        }

        // ✅ ترم
        if ($packageId == PackagesTypeEnum::TERM->value) {
            if (!$semester) {
                return ['success' => false, 'message' => 'لازم تبعت رقم الترم'];
            }

            $endDate = now()->addMonths(3);

            $subscription = SubScription::create([
                'user_id'    => $userId,
                'package_id' => $packageId,
                'status'     => SubScriptionEnum::PENDING,
                'start_date' => now(),
                'end_date'   => $endDate,
                'semester'   => $semester, // ✅ نخزن رقم الترم
            ]);

            return ['success' => true, 'subscription' => $subscription];
        }

        return ['success' => false, 'message' => 'نوع الباقة غير صحيح'];
    }
}
