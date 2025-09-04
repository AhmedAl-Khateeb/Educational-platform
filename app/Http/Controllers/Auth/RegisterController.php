<?php

namespace App\Http\Controllers\Auth;

use App\Enums\AuthTypeEnum;
use App\Enums\ClassEnum;
use App\Enums\UserStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\GuardianRegisterRequest;
use App\Http\Requests\Auth\StudentRegisterRequest;
use App\Http\Resources\Auth\GuardianResource;
use App\Http\Resources\Auth\StudentResource;
use App\Models\Admin;
use App\Models\User;
use App\Notifications\DashboardNotification;
use App\Services\OTPService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class RegisterController extends Controller
{

    public function registerStudent(StudentRegisterRequest $request, OTPService $otpService)
    {
        $data = $request->validated();

        $childCode = strtoupper(Str::random(6));
        while (User::where('child_code', $childCode)->exists()) {
            $childCode = strtoupper(Str::random(6));
        }

        $user = User::create([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'] ?? null,
            'type' => AuthTypeEnum::STUDENT,
            'country_id' => $data['country_id'],
            'governorate_id' => $data['governorate_id'],
            'grade_id' => $data['grade_id'],
            'section_id' => $data['section_id'],
            'child_code' => $childCode,
            'password' => Hash::make($data['password']),
            'is_active' => UserStatusEnum::WAITING,
        ]);

        // توليد OTP مرة واحدة وإرساله
        if (!empty($user->email)) {
            $otp = $otpService->otp(['email' => $user->email]);
        }

        $admins = Admin::all();
        foreach ($admins as $admin) {
            $admin->notify(new DashboardNotification("طالب جديد سجل: {$user->name}"));
        }

        return response()->json([
            'message' => 'Student registered successfully',
            'user' => new StudentResource($user),
            'otp' => $otp->code ?? null, // لو عايز تبعث الكود في الرد
        ], 201);
    }



    public function registerGuardian(GuardianRegisterRequest $request, OTPService $otpService)
    {
        $data = $request->validated();

        // تحقق من وجود الطالب بالكود
        $student = User::where('child_code', $data['child_code'])
            ->where('type', AuthTypeEnum::STUDENT)
            ->first();

        if (!$student) {
            return response()->json([
                'message' => 'Invalid child code, student not found.'
            ], 422);
        }

        // تحقق من وجود Guardian بنفس رقم الهاتف لمنع التكرار
        $existingGuardian = User::where('phone', $data['phone'])
            ->where('type', AuthTypeEnum::GUARDIAN)
            ->first();

        if ($existingGuardian) {
            return response()->json([
                'message' => 'Guardian with this phone number already registered.'
            ], 422);
        }

        // إنشاء ولي الأمر
        $user = User::create([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'type' => AuthTypeEnum::GUARDIAN,
            'password' => Hash::make($data['password']),
            'is_active' => UserStatusEnum::WAITING,
            'child_code' => $data['child_code'],
        ]);

        // إرسال إشعار للإدمن
        $admins = Admin::all();
        foreach ($admins as $admin) {
            $admin->notify(new DashboardNotification("ولي أمر جديد سجل: {$user->name}"));
        }

        // توليد OTP وإرسال الإيميل مرة واحدة
        if (!empty($user->email)) {
            $otp = $otpService->otp(['email' => $user->email]);
        }

        return response()->json([
            'message' => 'Guardian registered successfully',
            'user' => new GuardianResource($user),
            'otp'  => $otp->code ?? null, // ترجع الكود في الرد إذا أردت
        ], 201);
    }
}
