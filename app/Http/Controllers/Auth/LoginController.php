<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginGuardianRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\Auth\LoginGuardianResource;
use App\Services\LoginService;
use App\Traits\HttpResponse;
use App\Http\Resources\Auth\LoginStudantResource;


class LoginController extends Controller
{
    use HttpResponse;

    public function __construct(private readonly LoginService $loginService) {}

    public function login(LoginRequest $request)
    {
        $result = $this->loginService->loginUser($request->all());

        if (!$result['success']) {
            return response()->json([
                'message' => $result['message'],
                'type' => 'error'
            ], 422);
        }

        $data = LoginStudantResource::make($result['user'])->toArray(request());
        $data['token'] = 'Bearer ' . $result['token'];
        return response()->json([
            'message' => 'تم تسجيل الدخول بنجاح',
            'data' => $data
        ]);
    }
}
