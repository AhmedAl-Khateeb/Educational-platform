<?php

namespace App\Services\Api;

use App\Enums\AuthTypeEnum;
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
        $user = $userId
            ? User::findOrFail($userId)
            : auth()->user();

        // لو الأب عنده child_code هنجيب ابنه
        $student = null;
        if ($user->child_code) {
            $student = User::where('child_code', $user->child_code)
                ->where('type', AuthTypeEnum::STUDENT)
                ->orderBy('id', 'asc')
                ->first();
        }

        // لو لقى ابنه → نستعمل بياناته، لو لا → نكمل بالـ user نفسه
        $targetUser = $student ?? $user;

        $query = Course::with([
            'lessons.files',
            'lessons.homeworks',
            'lessons.tests',
            'admin',
            'category',
            'comments',
            'ratings'
        ])->where('status', 1);

        // الفلترة بالصف والقسم حسب targetUser (مش الأب دايمًا)
        if ($targetUser->grade_id && $targetUser->section_id) {
            \Log::channel('stack')->info("Target User Debug", [
                'id' => $targetUser->id,
                'grade_id' => $targetUser->grade_id,
                'section_id' => $targetUser->section_id
            ]);

            $query->where('grade_id', $targetUser->grade_id)
                ->where('section_id', $targetUser->section_id);
        }

        $courses = $query->latest()->paginate(10);

        // زيادة المشاهدات
        $courses->getCollection()->each(function ($course) {
            $course->increment('views');
        });

        return $courses;
    }




    // public function show($id, $userId = null)
    // {

    //     $user = $userId
    //         ? User::findOrFail($userId)
    //         : auth()->user();

    //     // لو الأب عنده child_code هنجيب ابنه
    //     $student = null;
    //     if ($user->child_code) {
    //         $student = User::where('child_code', $user->child_code)
    //             ->where('type', AuthTypeEnum::STUDENT)
    //             ->orderBy('id', 'asc')
    //             ->first();
    //     }

    //     // لو لقى ابنه → نستعمل بياناته، لو لا → نكمل بالـ user نفسه
    //     $targetUser = $student ?? $user;

    //     $query = Course::with([
    //         'lessons.files',
    //         'lessons.homeworks',
    //         'lessons.tests',
    //         'admin',
    //         'category',
    //         'comments',
    //         'ratings'
    //     ])->where('status', 1);

    //     // فلترة حسب grade و section
    //     if ($userId) {
    //         $user = User::findOrFail($userId);
    //         $query->where('grade_id', $user->grade_id)
    //             ->where('section_id', $user->section_id);
    //     }

    //     $course = $query->findOrFail($id);
    //     $course->increment('views');

    //     if ($userId) {
    //         // تحقق من الاشتراك النشط
    //         $subscription = SubScription::where('user_id', $userId)
    //             ->where('status', SubScriptionEnum::ACTIVE)
    //             ->where(function ($q) use ($id) {
    //                 $q->where('course_id', $id)
    //                     ->orWhereNull('course_id');
    //             })->first();

    //         if (!$subscription) {
    //             throw new \Illuminate\Auth\Access\AuthorizationException(
    //                 'You must have an active subscription to access this course.'
    //             );
    //         }

    //         // حسب نوع الاشتراك
    //         switch ($subscription->package_id) {
    //             case PackagesTypeEnum::SECTION->value:
    //                 // إذا كانت باقة الحصة، يشوف الدرس المحدد فقط
    //                 $lessonIds = $subscription->lesson_id ? [$subscription->lesson_id] : [];
    //                 $course->lessons = $course->lessons->whereIn('id', $lessonIds);
    //                 break;

    //             case PackagesTypeEnum::MONTHLY->value:
    //             case PackagesTypeEnum::TERM->value:
    //                 // باقة شهرية أو ترم: يشوف كل الدروس
    //                 break;

    //             default:
    //                 throw new \Illuminate\Auth\Access\AuthorizationException(
    //                     'Invalid subscription type.'
    //                 );
    //         }
    //     }

    //     return $course;
    // }

    public function show($id, $userId = null)
    {
        // ✅ جيب المستخدم أو الابن لو Guardian
        $user = $userId
            ? User::findOrFail($userId)
            : auth()->user();

        $student = null;
        if ($user->type === AuthTypeEnum::GUARDIAN && $user->child_code) {
            $student = User::where('child_code', $user->child_code)
                ->where('type', AuthTypeEnum::STUDENT)
                ->orderBy('id', 'asc')
                ->first();
        }

        $targetUser = $student ?? $user;

        $query = Course::with([
            'lessons.files',
            'lessons.homeworks',
            'lessons.tests',
            'admin',
            'category',
            'comments',
            'ratings'
        ])->where('status', 1)
            ->where('grade_id', $targetUser->grade_id)
            ->where('section_id', $targetUser->section_id);

        $course = $query->findOrFail($id);
        $course->increment('views');

        // ✅ تحقق من الاشتراك النشط للطالب (مش ولي الأمر)
        $subscription = SubScription::where('user_id', $targetUser->id)
            ->where('status', SubScriptionEnum::ACTIVE)
            ->where(function ($q) use ($id) {
                $q->where('course_id', $id)
                    ->orWhereNull('course_id'); // لو الاشتراك مش مربوط بكورس معين
            })->first();

        if (!$subscription) {
            throw new \Illuminate\Auth\Access\AuthorizationException(
                'You must have an active subscription to access this course.'
            );
        }

        // ✅ فلترة حسب نوع الاشتراك
        switch ($subscription->package_id) {
            case PackagesTypeEnum::SECTION->value:
                // لو اشتراك على حصة → يعرض بس الدرس المحدد
                $lessonIds = $subscription->lesson_id ? [$subscription->lesson_id] : [];
                $course->lessons = $course->lessons->whereIn('id', $lessonIds);
                break;

            case PackagesTypeEnum::MONTHLY->value:
                if ($course->month != $subscription->month) {
                    throw new \Illuminate\Auth\Access\AuthorizationException(
                        "هذا الكورس ليس ضمن اشتراكك الشهري الحالي."
                    );
                }
                break;

            case PackagesTypeEnum::TERM->value:
                if ($course->semester != $subscription->semester) {
                    throw new \Illuminate\Auth\Access\AuthorizationException(
                        "هذا الكورس ليس ضمن اشتراكك الحالي لهذا الترم."
                    );
                }
                break;


            default:
                throw new \Illuminate\Auth\Access\AuthorizationException(
                    'Invalid subscription type.'
                );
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
