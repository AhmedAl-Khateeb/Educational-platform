<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\CodeRequest;
use App\Services\VeriFyService;
use App\Traits\HttpResponse;

class VeriFyController extends Controller
{
    use HttpResponse;

    public function __construct(private readonly VeriFyService $veriFyService) {}

    public function verify(CodeRequest $codeRequest)
    {
        $this->veriFyService->verify($codeRequest->validated());
        $response = [];
        return $this->okResponse($response, __('User account verified successfully'));
    }
}
