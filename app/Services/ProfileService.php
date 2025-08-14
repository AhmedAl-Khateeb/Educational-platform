<?php

namespace App\Services;

use App\Enums\StudentPhotoEnum;
use App\Helpers\MediaHelper;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Modules\Auth\Enum\UserPhoto;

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
        MediaHelper::uploadMedia($user, $data['image'] ?? null, StudentPhotoEnum::IMAGE);
        $user->update(Arr::except($data, ['image']));
        return $user;
    }
}
