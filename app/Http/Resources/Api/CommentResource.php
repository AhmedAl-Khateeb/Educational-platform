<?php

namespace App\Http\Resources\Api;

use App\Enums\StudentPhotoEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommentResource extends JsonResource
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
            'comment' => $this->whenHas('comment'),
            'created_at' => $this->whenHas('created_at'),
            'user' => [
                "id" => $this->user?->id,
                "name" => $this->user?->name,
                'image' =>  $this->user?->getFirstMediaUrl(StudentPhotoEnum::IMAGE),
            ],
            'replies_count' => $this->replies->count(),
            'replies' => $this->whenLoaded('replies', function () {
                return CommentResource::collection($this->replies);
            }),
        ];
    }
}
