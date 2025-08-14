<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\LogoutService;
use App\Traits\HttpResponse;

class LogoutController extends Controller
{
    use HttpResponse;

    public function __construct(private readonly LogoutService $logoutService) {}

    public function logout()
    {
        $this->logoutService->logout();
        return $this->okResponse(null, __('logout_successfully', [], Request()->header('Accept-language')));
    }
}
