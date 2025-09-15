<?php

namespace App\Http\Controllers;

use App\Enums\AuthTypeEnum;
use App\Enums\PackagesTypeEnum;
use App\Enums\SubScriptionEnum;
use App\Enums\UserStatusEnum;
use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\Course;
use App\Models\Governorate;
use App\Models\Lesson;
use App\Models\SubScription;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
        $governorateCount = Governorate::count();
        $countryCount = Country::count();

        $studentApprovedCount = User::where('type', AuthTypeEnum::STUDENT)->where('is_active', UserStatusEnum::APPROVED)->count();
        $studentWaitingCount = User::where('type', AuthTypeEnum::STUDENT)->where('is_active', UserStatusEnum::WAITING)->count();
        $studentRejectedCount = User::where('type', AuthTypeEnum::STUDENT)->where('is_active', UserStatusEnum::REJECTED)->count();

        // اولى اعدادى
        $firstMiddel = User::where('grade_id', 1)->where('section_id', 1)->where('type', AuthTypeEnum::STUDENT)->count();
        $secodeMiddel = User::where('grade_id', 1)->where('section_id', 2)->where('type', AuthTypeEnum::STUDENT)->count();
        $thirdMiddel = User::where('grade_id', 1)->where('section_id', 3)->where('type', AuthTypeEnum::STUDENT)->count();

        //الثانويه
        $firstHigh = User::where('grade_id', 2)->where('section_id', 4)->where('type', AuthTypeEnum::STUDENT)->count();
        $secodeHigh = User::where('grade_id', 2)->where('section_id', 5)->where('type', AuthTypeEnum::STUDENT)->count();
        $thirdHigh = User::where('grade_id', 2)->where('section_id', 6)->where('type', AuthTypeEnum::STUDENT)->count();

        $guardianApprovedCount = User::where('type', AuthTypeEnum::GUARDIAN)->where('is_active', UserStatusEnum::APPROVED)->count();
        $guardianWaitingCount = User::where('type', AuthTypeEnum::GUARDIAN)->where('is_active', UserStatusEnum::WAITING)->count();
        $guardianRejectedCount = User::where('type', AuthTypeEnum::GUARDIAN)->where('is_active', UserStatusEnum::REJECTED)->count();

        $coursesCount = Course::where('status', 1)->count();
        $lessonsCount = Lesson::where('status', 1)->count();

        $subscription_sections = SubScription::where('package_id', 1)->where('status', SubScriptionEnum::ACTIVE)->count();
        $subscription_monthly = SubScription::where('package_id', 2)->where('status', SubScriptionEnum::ACTIVE)->count();
        $subscription_term = SubScription::where('package_id', 3)->where('status', SubScriptionEnum::ACTIVE)->count();

        $subscriptionWaitingCount = SubScription::where('status', SubScriptionEnum::PENDING)->count();
        $subscriptionRejectedCount = SubScription::where('status', SubScriptionEnum::CANCELED)->count();


        // بيانات الطلاب لكل فئة دراسية
        $sectionsPreparatory = [
            1 => 'الصف الأول الإعدادي',
            2 => 'الصف الثاني الإعدادي',
            3 => 'الصف الثالث الإعدادي',
        ];

        $studentsPerSectionPreparatory = [];
        foreach ($sectionsPreparatory as $sectionId => $sectionName) {
            $studentsPerSectionPreparatory[$sectionName] = User::where('type', AuthTypeEnum::STUDENT)
                ->where('grade_id', 1)
                ->where('section_id', $sectionId)
                ->count();
        }

        $sectionsSecondary = [
            4 => 'الصف الأول الثانوي',
            5 => 'الصف الثاني الثانوي',
            6 => 'الصف الثالث الثانوي',
        ];

        $studentsPerSectionSecondary = [];
        foreach ($sectionsSecondary as $sectionId => $sectionName) {
            $studentsPerSectionSecondary[$sectionName] = User::where('type', AuthTypeEnum::STUDENT)
                ->where('grade_id', 2)
                ->where('section_id', $sectionId)
                ->count();
        }


        // بيانات الاشتراكات لكل باقة
        $subscriptionsCount = [
            'Section' => SubScription::where('package_id', PackagesTypeEnum::SECTION->value)->count(),
            'Monthly' => SubScription::where('package_id', PackagesTypeEnum::MONTHLY->value)->count(),
            'Term'    => SubScription::where('package_id', PackagesTypeEnum::TERM->value)->count(),
        ];


        return view('admin.home.index', compact(
            'governorateCount',
            'countryCount',
            'studentApprovedCount',
            'studentWaitingCount',
            'studentRejectedCount',
            'guardianApprovedCount',
            'guardianWaitingCount',
            'guardianRejectedCount',
            'coursesCount',
            'lessonsCount',
            'subscription_sections',
            'subscription_monthly',
            'subscription_term',
            'subscriptionWaitingCount',
            'subscriptionRejectedCount',
            'subscriptionsCount',
            'studentsPerSectionPreparatory',
            'studentsPerSectionSecondary',
            'firstMiddel',
            'secodeMiddel',
            'thirdMiddel',
            'firstHigh',
            'secodeHigh',
            'thirdHigh',
        ));
    }
}
