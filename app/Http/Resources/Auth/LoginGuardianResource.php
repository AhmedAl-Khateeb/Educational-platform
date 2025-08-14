<?php

namespace App\Http\Resources\Auth;

use App\Enums\AuthTypeEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LoginGuardianResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'phone' => $this->phone,
            'type'  => AuthTypeEnum::alphaTypes()[$this->type] ?? $this->type,
            'is_active' => $this->is_active,
            'token' => $this->when(
                isset($this->token),
                'Bearer ' . (
                    $this->token instanceof \Laravel\Sanctum\NewAccessToken
                    ? $this->token->plainTextToken
                    : $this->token
                )
            )
        ];
    }
}
