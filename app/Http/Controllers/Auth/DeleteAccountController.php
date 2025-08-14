<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\DeleteAccountService;
use App\Traits\HttpResponse;
use Illuminate\Http\Request;

class DeleteAccountController extends Controller
{
    use   HttpResponse;

    public function __construct(public DeleteAccountService $deleteAccountService) {}

    public function deleteAccount(Request $request)
    {
        $deleted = $this->deleteAccountService->deleteAccount($request);

        if (! $deleted) {
            return $this->errorResponse('Invalid or missing token', 401);
        }
        return $this->successResponse('Account deleted successfully');
    }
}
