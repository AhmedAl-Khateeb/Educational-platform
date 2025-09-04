<?php

namespace App\Services;

use App\Helpers\ImageManger;
use Illuminate\Support\Facades\Log;

class ProfileService
{

    public function profile()
    {
        $user = auth('sanctum')->user();

        if (!$user) {
            Log::warning('Profile fetch failed: No authenticated user found', [
                'auth_guard' => 'sanctum'
            ]);
            abort(401, 'Unauthenticated');
        }

        Log::info('Profile fetched successfully', [
            'user_id' => $user->id,
            'user_name' => $user->name,
            'user_type' => $user->type ?? null
        ]);

        return $user;
    }

    public function updateProfile($data)
    {
        $user = auth('sanctum')->user();
        $imageManager = new ImageManger();

        // تحديث الصورة
        if (isset($data['image'])) {
            // لو عنده صورة قديمة امسحها
            if ($user->image) {
                $imageManager->deleteImage($user->image);
            }

            // رفع الصورة الجديدة
            $imagePath = $imageManager->uploadImage('users', $data['image'], 'public');
            $data['image'] = $imagePath;
        }

        // تحديث باقي الحقول
        $user->update($data);

        return $user;
    }
}
