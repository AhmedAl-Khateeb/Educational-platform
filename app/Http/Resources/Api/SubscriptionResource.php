<?php

namespace App\Http\Resources\Api;

use App\Enums\SubScriptionEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SubscriptionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'package_name' => $this->package->name,
            'package_type' => $this->when(
                !empty($this->month) || !empty($this->semester),
                $this->month ? 'شهري' : ($this->semester ? 'ترم' : 'غير محدد')
            ),
            'start_date' => $this->start_date ? $this->start_date->format('Y-m-d') : '',
            'end_date'   => $this->end_date ? $this->end_date->format('Y-m-d') : '',
            'status' => SubScriptionEnum::getLabel($this->status),
            'lesson' => $this->when(!empty($this->lesson_id), $this->lesson ? $this->lesson->title : null),
            'semester' => $this->when(!empty($this->semester), $this->semester),
            'month' => $this->when(!empty($this->month), $this->month),
        ];
    }
}
