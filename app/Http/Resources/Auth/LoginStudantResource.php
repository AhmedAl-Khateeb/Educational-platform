<?php

namespace App\Http\Resources\Auth;

use App\Enums\AuthTypeEnum;
use App\Enums\ClassEnum;
use App\Enums\StudentPhotoEnum;
use Illuminate\Http\Resources\Json\JsonResource;

class LoginStudantResource extends JsonResource
{
    public function toArray($request)
    {
        $data = [
            'id'          => $this->id,
            'name'        => $this->name,
            'image'       => $this->getFirstMediaUrl(StudentPhotoEnum::IMAGE) ?: null,
            'phone'       => $this->phone,
            'email'       => $this->email,
            'type'        => AuthTypeEnum::alphaTypes()[$this->type] ?? $this->type,
            'class'       => ClassEnum::labels()[$this->class] ?? $this->class,
            'country'     => $this->country?->name,
            'governorate' => $this->governorate?->name,
            'child_code'  => $this->child_code,
            'is_active'   => $this->is_active,
            'token'       => $this->when(
                isset($this->token),
                'Bearer ' . (
                    $this->token instanceof \Laravel\Sanctum\NewAccessToken
                    ? $this->token->plainTextToken
                    : $this->token
                )
            )
        ];

        // يحذف أي key قيمته null
        return collect($data)->filter(fn($value) => !is_null($value))->toArray();
    }
}
