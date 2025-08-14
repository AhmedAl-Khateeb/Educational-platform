<?php

namespace App\Http\Resources\Auth;

use App\Enums\AuthTypeEnum;
use App\Enums\ClassEnum;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'phone' => $this->phone,
            'email' => $this->email,
            'type'  => AuthTypeEnum::alphaTypes()[$this->type] ?? $this->type,
            'class'       => ClassEnum::labels()[$this->class] ?? $this->class,
            'country' => $this->country->name,
            'governorate' => $this->governorate->name,
            'child_code' => $this->child_code,
            'is_active' => $this->is_active,
        ];
    }
}
