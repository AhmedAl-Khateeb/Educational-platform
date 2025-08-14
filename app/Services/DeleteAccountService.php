<?php

namespace App\Services;

use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;

class DeleteAccountService
{
    public function deleteAccount(Request $request): bool
    {
        $bearer = $request->bearerToken() ?? $request->query('token');
        if (! $bearer) {
            return false;
        }
        $token = PersonalAccessToken::findToken($bearer);
        if (! $token || ! $token->tokenable) {
            return false;
        }
        $user = $token->tokenable;
        $user->tokens()->delete();
        $user->forceDelete();
        return true;
    }
}
