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
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class RegisterController extends Controller
{

    public function registerStudent(StudentRegisterRequest $request)
    {
        $data = $request->validated();

        $childCode = strtoupper(Str::random(6)); // كود عشوائي من 8 حروف/أرقام

        // نتأكد أنه فريد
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
            'class' => $data['class'],
            'child_code' => $childCode, // حفظ الكود
            'password' => Hash::make($data['password']),
            'is_active' => UserStatusEnum::WAITING,
        ]);

        $user->load(['country', 'governorate']);

        return response()->json([
            'message' => 'Student registered successfully',
            'user' => new StudentResource($user),
        ], 201);
    }



    public function registerGuardian(GuardianRegisterRequest $request)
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
        // تحقق من وجود Guardian بنفس رقم الهاتف لمنع تكرار الولي أمر
        $existingGuardian = User::where('phone', $data['phone'])
            ->where('type', AuthTypeEnum::GUARDIAN)
            ->first();
        if ($existingGuardian) {
            return response()->json([
                'message' => 'Guardian with this phone number already registered.'
            ], 422);
        }
        // إنشاء ولي أمر بدون تخزين child_code
        $user = User::create([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'type' => AuthTypeEnum::GUARDIAN,
            'password' => Hash::make($data['password']),
            'is_active' => UserStatusEnum::WAITING,
            'child_code' => null,
        ]);
        return response()->json([
            'message' => 'Guardian registered successfully',
            'user' => new GuardianResource($user),
        ], 201);
    }
}
