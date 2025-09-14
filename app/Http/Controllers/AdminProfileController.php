<?php

namespace App\Http\Controllers;

use App\Helpers\ImageManger;
use App\Http\Requests\Web\AdminProfileRequest;
use App\Models\Admin;
use Illuminate\Support\Facades\Session;

class AdminProfileController extends Controller
{
    public function profile()
    {
        $user = Admin::findOrFail(auth()->id());
        return view('admin.pages.profile.updateProfile', compact('user'));
    }

    public function updateProfile(AdminProfileRequest $profileRequest)
    {
        $user = auth()->user();
        $data = $profileRequest->validated();

        $imageManager = new ImageManger();

        if (!empty($data['image'])) {
            if ($user->image) {
                $imageManager->deleteImage($user->image, 'public');
            }

            $imagePath = $imageManager->uploadImage('admins', $data['image'], 'public');
            $data['image'] = $imagePath;
        }

        $user->update($data);

        Session::flash('message', [
            'type' => 'success',
            'text' => __('User updated successfully')
        ]);

        return redirect()->back()->with('edit', 'تم تحديث الملف الشخصي بنجاح');
    }
}
