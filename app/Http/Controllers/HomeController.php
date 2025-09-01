<?php

namespace App\Http\Controllers;

use App\Enums\AuthTypeEnum;
use App\Enums\SubScriptionEnum;
use App\Enums\UserStatusEnum;
use App\Http\Controllers\Controller;
use App\Models\Admin;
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
        ));
    }
}
