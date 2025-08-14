<?php

namespace App\Http\Controllers;

use App\Enums\AuthTypeEnum;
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
        $studentCount = User::where('type', AuthTypeEnum::STUDENT)->count();
        $guardianCount = User::where('type', AuthTypeEnum::GUARDIAN)->count();

        return view('admin.home.index', compact('governorateCount', 'countryCount', 'studentCount', 'guardianCount'));
    }
}
