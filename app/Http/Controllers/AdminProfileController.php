<?php

namespace App\Http\Controllers;

use App\Enums\UserPhoto;
use App\Helpers\MediaHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\AdminProfileRequest;
use App\Models\Admin;
use App\Models\User;
use Illuminate\Support\Facades\Session;

class AdminProfileController extends Controller
{
    public function profile()
    {
        $user = Admin::where('id', auth()->user()->id)->first();
        return view('Admin.pages.profile.updateProfile', compact('user'));
    }

    public function updateProfile(AdminProfileRequest $profileRequest)
    {
        $user = auth()->user();
        $data = $profileRequest->validated();
        MediaHelper::uploadMedia($user, $data['image'] ?? null, UserPhoto::IMAGE);
        // dd($data);
        $user->update($data);
        Session::flash('message', ['type' => 'success', 'text' => __('User updated successfully')]);
        return redirect()->back();
    }
}
