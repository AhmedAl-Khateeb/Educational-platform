<?php

namespace App\Services;

use App\Enums\AuthTypeEnum;
use App\Models\User;
use App\Models\Otp;

class VeriFyService
{
    public function __construct(public User $user) {}

    public function verify($data)
    {
        $otpEntry = Otp::when(!empty($data['email']), fn($q) => $q->where('email', $data['email']))
            ->when(!empty($data['phone']), fn($q) => $q->where('phone', $data['phone']))
            ->where('code', $data['otp'])
            ->where('expire_at', '>', now())
            ->first();

        if (!$otpEntry) {
            return response()->json([
                'message' => __('Wrong or expired OTP code', [], request()->header('Accept-language')),
                'success' => false
            ], 400);
        }

        // تحديث المستخدم وتحديد تاريخ التحقق
        User::where('email', $data['email'] ?? null)
            ->orWhere('phone', $data['phone'] ?? null)
            ->update([
                'type' => AuthTypeEnum::STUDENT,
                'email_verified_at' => now(),
            ]);

        // حذف جميع أكواد OTP المرتبطة بنفس الإيميل أو الهاتف
        Otp::where('email', $data['email'] ?? null)
            ->orWhere('phone', $data['phone'] ?? null)
            ->delete();

        return response()->json([
            'message' => __('OTP verified successfully', [], request()->header('Accept-language')),
            'success' => true
        ]);
    }
}
