<?php

namespace App\Http\Controllers;

use App\Enums\StudentPhotoEnum;
use App\Helpers\MediaHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Web\AdminProfileRequest;
use App\Models\Admin;
use Illuminate\Support\Facades\Session;

class AdminProfileController extends Controller
{
    public function profile()
    {
        $user = Admin::where('id', auth()->user()->id)->first();
        return view('admin.pages.profile.updateProfile', compact('user'));
    }

    public function updateProfile(AdminProfileRequest $profileRequest)
    {
        $user = auth()->user();
        $data = $profileRequest->validated();
        MediaHelper::uploadMedia($user, $data['image'] ?? null, StudentPhotoEnum::IMAGE);
        $user->update($data);
        Session::flash('message', ['type' => 'success', 'text' => __('User updated successfully')]);
        return redirect()->back();
    }
}
