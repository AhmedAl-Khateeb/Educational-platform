<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ChangePassworddRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Http\Requests\Auth\SendCodeRequest;
use App\Http\Requests\Auth\VerifyOtpPasswordRequest;
use App\Http\Resources\Auth\LoginStudantResource;
use App\Services\PasswordService;
use App\Traits\HttpResponse;

class PasswordController extends Controller
{
    use HttpResponse;

    public function __construct(private readonly PasswordService $passwordService) {}

    public function forgetPassword(SendCodeRequest $sendCodeRequest)
    {
        $result = $this->passwordService->forgetPassword($sendCodeRequest->validated());
        $response = [
            'email' => $result['email'],
            'otp' => $result['code']
        ];
        return $this->okResponse($response, __('Code sent successfully', [], Request()->header('Accept-language')));
    }

    // OTPController.php

    public function verifyOtp(VerifyOtpPasswordRequest $request)
    {
        $otp = $this->passwordService->verifyOtp($request->validated());
        if (!$otp) {
            return $this->errorResponse(message: __('Invalid or expired OTP'), code: 400);
        }
        return $this->okResponse(['email' => $otp->email], __('OTP verified successfully'));
    }


    public function resetPassword(ResetPasswordRequest $request)
    {
        $user = $this->passwordService->resetPassword($request->validated());
        return $this->okResponse(LoginStudantResource::make($user), __('The password has been reset successfully'));
    }

    public function changePassword(ChangePassworddRequest $changePassword)
    {
        $user = $this->passwordService->changePassword($changePassword->validated());
        return $this->okResponse(LoginStudantResource::make($user), __('The password has been changed successfully', [], Request()->header('Accept-language')));
    }
}
