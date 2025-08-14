<?php

namespace App\Services;

use App\Enums\UserStatusEnum;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class LoginService
{
    // public function loginUser(array $data)
    // {
    //     $user = User::query()
    //         ->when(!empty($data['email']), fn($q) => $q->where('email', $data['email']))
    //         ->when(!empty($data['phone']), fn($q) => $q->where('phone', $data['phone']))
    //         ->first();

    //     if (!$user || !Hash::check($data['password'], $user->password)) {
    //         return [
    //             'success' => false,
    //             'message' => __('dashboard.Invalid login data')
    //         ];
    //     }

    //     if ($user->is_active == UserStatusEnum::WAITING->value) {
    //         return [
    //             'success' => false,
    //             'message' => __('dashboard.account_pending'),
    //         ];
    //     }

    //     if ($user->is_active == UserStatusEnum::REJECTED->value) {
    //         return [
    //             'success' => false,
    //             'message' => __('dashboard.account_rejected'),
    //         ];
    //     }


    //     if (!empty($data['fcm_token'])) {
    //         $user->fcm_token = $data['fcm_token'];
    //     }
    //     $user->last_login_at = now();
    //     $user->save();

    //     $token = $user->createToken("API TOKEN")->plainTextToken;

    //     return [
    //         'success' => true,
    //         'user' => $user,
    //         'token' => $token
    //     ];
    // }


    public function loginUser(array $data)
    {
        $user = User::query()
            ->when(
                filter_var($data['login'], FILTER_VALIDATE_EMAIL), // إذا كان إيميل
                fn($q) => $q->where('email', $data['login']),
                fn($q) => $q->where('phone', $data['login']) // إذا كان رقم
            )
            ->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            return [
                'success' => false,
                'message' => __('dashboard.Invalid login data')
            ];
        }

        if ($user->is_active == UserStatusEnum::WAITING->value) {
            return [
                'success' => false,
                'message' => __('dashboard.account_pending'),
            ];
        }

        if ($user->is_active == UserStatusEnum::REJECTED->value) {
            return [
                'success' => false,
                'message' => __('dashboard.account_rejected'),
            ];
        }

        if (!empty($data['fcm_token'])) {
            $user->fcm_token = $data['fcm_token'];
        }
        $user->last_login_at = now();
        $user->save();

        $token = $user->createToken("API TOKEN")->plainTextToken;

        return [
            'success' => true,
            'user' => $user,
            'token' => $token
        ];
    }
}
