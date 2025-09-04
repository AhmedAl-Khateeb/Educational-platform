<?php

namespace App\Http\Resources\Api;

use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ViewResource extends JsonResource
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
            'title' => $this->title,
            'description' => $this->description,
            'sections' => Section::all()->map(function ($section) {
                return [
                    'id' => $section->id,
                    'name' => $section->getTranslation('name', app()->getLocale()),
                ];
            }),

        ];
    }
}
