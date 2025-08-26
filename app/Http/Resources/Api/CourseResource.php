<?php

namespace App\Http\Resources\Api;

use App\Enums\StudentPhotoEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $subscription = $this->subscriptions()
            ->where('user_id', auth('sanctum')->id())
            ->where('course_id', $this->id)
            ->orWhere('course_id', null)
            ->first();

        return [
            'id' => $this->id,
            'name' => $this->getTranslation('name', app()->getLocale()),
            'description' => $this->getTranslation('description', app()->getLocale()),
            'price' => $this->price,
            'image' => $this->image,
            // 'teacher' => $this->admin->name,
            'teacher_image' => $this->admin?->getFirstMediaUrl(StudentPhotoEnum::IMAGE) ?: '',
            'comments_count' => $this->comments()->count(),
            'category_id' => $this->category_id,
            'category' => $this->category->name,
            'grade' => $this->grade->name,
            'section' => $this->section->name,
            'views' => $this->views,
            'subscriber' => $subscription ? (int) $subscription->subscriber : 0,
            'average_rating' => round($this->averageRating(), 2),
            'lessons' => $this->lessons->map(function ($lesson) {
                return [
                    'videos' => $lesson->video_url ? [
                        [
                            'id' => $lesson->id,
                            'title' => $lesson->title,
                            'video_path' => str_starts_with($lesson->video_url, 'http') ? $lesson->video_url : url($lesson->video_url)
                        ]
                    ] : [],
                    'files' => $lesson->files->map(function ($file) {
                        return [
                            'id' => $file->id,
                            'title' => $file->title,
                            'file_path' => $file->file_path,
                        ];
                    }),
                    'homeworks' => $lesson->homeworks->map(function ($homework) {
                        return [
                            'id' => $homework->id,
                            'name' => $homework->name,
                            'degree' => $homework->degree,
                            'status' => $homework->status,
                        ];
                    }),
                    'tests' => $lesson->tests->map(function ($exam) {
                        return [
                            'id' => $exam->id,
                            'name' => $exam->name,
                            'degree' => $exam->degree,
                            'start_time' => $exam->start_time,
                            'end_time' => $exam->end_time,
                            'status' => (int)$exam->status,
                        ];
                    }),
                ];
            }),
        ];
    }
}
