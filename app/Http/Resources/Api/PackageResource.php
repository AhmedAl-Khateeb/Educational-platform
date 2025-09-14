<?php

namespace App\Http\Resources\Api;

use App\Enums\PackagesTypeEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PackageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->getTranslation('name', app()->getLocale()),
            'duration_label' => PackagesTypeEnum::getLabel($this->duration),
            'price' => (int) $this->price,
            // 'grade' => $this->grade->name,
            // 'section' => $this->section->name,
        ];
    }
}
