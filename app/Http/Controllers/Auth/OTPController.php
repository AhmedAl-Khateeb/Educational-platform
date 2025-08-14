<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\OTPRequest;
use App\Services\OTPService;
use App\Traits\HttpResponse;

class OTPController extends Controller
{
    use HttpResponse;

    public function __construct(private readonly OTPService $otpservice) {}

    public function otp(OTPRequest $request)
    {
        $user = $this->otpservice->otp($request->validated());
        if (!$user) {
            return $this->errorResponse(message: 'User not found or OTP not generated', code: 404);
        }
        return $this->okResponse([
            'otp' => $user->code,
        ], message: translate_success_message('otp', 'created'));
    }
}
