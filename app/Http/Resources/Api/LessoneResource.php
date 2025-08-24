<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class LessoneResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'course_id' => $this->course_id,
            'video_url' => str_starts_with($this->video_url, 'http') ? $this->video_url : url($this->video_url),
            'files' => LessonFileResource::collection($this->files),
            'exams' => LessonExamResource::collection($this->whenLoaded('exams')),
            'assignments' => LessonAssignmentResource::collection($this->whenLoaded('assignments')),
        ];
    }
}
