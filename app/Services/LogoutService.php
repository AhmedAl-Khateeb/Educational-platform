<?php

namespace App\Services;

class LogoutService
{
    public function logout()
    {
        $user = auth('sanctum')->user();

        if ($user) {
            $user->update(['active' => 0]);
            $user->tokens()->delete();
            return [
                'success' => true,
                'message' => __('تم تسجيل الخروج بنجاح'),
                'user' => $user
            ];
        }

        // لو المستخدم مش موجود
        return [
            'success' => false,
            'message' => __('المستخدم غير موجود أو بيانات الدخول غير صحيحة')
        ];
    }
}
