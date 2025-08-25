<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class QuestionOptionResource extends JsonResource
{


    // private static int $counter = 0;

    public function toArray(Request $request): array
    {
        // self::$counter++;

        return [
            'id' => $this->id,
            'option_text' => $this->option_text,
        ];
    }
}
