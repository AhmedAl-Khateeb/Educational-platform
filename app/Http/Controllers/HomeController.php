<?php

namespace App\Http\Controllers;

use App\Enums\AuthTypeEnum;
use App\Enums\UserStatusEnum;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Country;
use App\Models\Governorate;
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

        return view('admin.home.index', compact(
            'governorateCount',
            'countryCount',
            'studentApprovedCount',
            'studentWaitingCount',
            'studentRejectedCount',
            'guardianApprovedCount',
            'guardianWaitingCount',
            'guardianRejectedCount',
        ));
    }
}
