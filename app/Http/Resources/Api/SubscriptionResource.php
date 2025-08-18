<?php

namespace App\Http\Resources\Api;

use App\Enums\SubScriptionEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SubscriptionResource extends JsonResource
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
            'package_name' => $this->package->name,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'remaining_sessions' => $this->remaining_sessions,
            'status' => SubScriptionEnum::getLabel($this->status),
        ];
    }
}
