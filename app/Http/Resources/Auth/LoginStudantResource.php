<?php

namespace App\Http\Resources\Auth;

use App\Enums\AuthTypeEnum;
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
            'grade_id'    => $this->grade_id,
            'grade'       => $this->grade?->name,
            'section_id'  => $this->section_id,
            'section'     => $this->section
                ? $this->section->getTranslation('name', app()->getLocale()) : null,
            'country_id'  => $this->country_id,
            'country'     => $this->country?->name,
            'governorate_id' => $this->governorate_id,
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
