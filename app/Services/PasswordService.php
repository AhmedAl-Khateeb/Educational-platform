<?php

namespace App\Services;

use App\Mail\OTPEmail;
use App\Models\Otp;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class PasswordService
{
    public function forgetPassword($data)
    {
        $code = mt_rand(1000, 9999);
        Otp::updateOrCreate(
            ['email' => $data['email']],
            [
                'code' => $code,
                'expire_at' => Carbon::now()->addMinutes(5),
            ]
        );
        Mail::to($data['email'])->send(new OTPEmail($code));
        return ['email' => $data['email'], 'code' => $code];
    }


    public function verifyOtp(array $data): ?object
    {
        $otp = Otp::where('email', $data['email'])
            ->where('code', $data['otp'])
            ->where('expire_at', '>', now())
            ->first();
        return $otp;
    }


    public function resetPassword(array $data): ?User
    {
        $otp = Otp::where('email', $data['email'])
            ->where('expire_at', '>', now())
            ->first();
        if (!$otp) {
            throw new \Exception(__('OTP not verified or expired'), 400);
        }
        $user = User::where('email', $data['email'])->firstOrFail();
        $user->update([
            'password' => \Hash::make($data['password']),
        ]);
        $otp->delete();
        \Auth::login($user);
        return $user;
    }

    public function changePassword($data)
    {
        $user = auth('sanctum')->user();
        $user->update(['password' => Hash::make($data['new_password'])]);
        return $user;
    }
}
