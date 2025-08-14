<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AboutUsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return
            [
                'title' => $this->getTranslation('title', app()->getLocale()),
                'description' => $this->getTranslation('description', app()->getLocale()),
                'image' => $this->image ? asset($this->image) : null,
            ];
    }
}
