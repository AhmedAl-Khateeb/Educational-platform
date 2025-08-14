<?php

namespace App\Services;

use App\Mail\OTPEmail;
use App\Models\Otp;
use Illuminate\Support\Facades\Mail;

class OTPService
{

    public function otp($data)
    {
        Otp::where('email', $data['email'] ?? null)
            ->orWhere('phone', $data['phone'] ?? null)
            ->delete();
        $otpCode = rand(1000, 9999);
        $otp = Otp::create([
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'code' => $otpCode,
            'expire_at' => now()->addMinutes(5),
        ]);
        if (!empty($otp->email)) {
            Mail::to($otp->email)->send(new OTPEmail($otp->code));
        }
        return $otp;
    }
}
