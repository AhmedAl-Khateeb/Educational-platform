<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseResource extends JsonResource
{

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->getTranslation('name', app()->getLocale()),
            'description' => $this->getTranslation('description', app()->getLocale()),
            'price' => $this->price,
            'image' => $this->image ? asset('storage/' . $this->image) : asset('storage/default.png'),
            'teacher_image' => $this->admin && $this->admin->image
                ? asset('storage/' . $this->admin->image)
                : '',

            'teacher' => $this->admin?->name,
            'comments_count' => $this->comments()->count(),
            'category_id' => $this->category_id,
            'category' => $this->category->name,
            'grade' => $this->grade->name,
            'section' => $this->section->name,
            'views' => $this->views,
            'subscriber' => (int) $this->subscriber,
            'average_rating' => round($this->averageRating(), 2),
            'lessons' => $this->lessons->map(function ($lesson) {
                return [
                    'videos' => $lesson->video_url ? [
                        [
                            'id' => $lesson->id,
                            'title' => $lesson->title,
                            'video_path' => $this->formatVideoUrl($lesson->video_url),
                        ]
                    ] : [],
                    'files' => $lesson->files->map(function ($file) {
                        return [
                            'id' => $file->id,
                            'title' => $file->title,
                            'file_path' => url('storage/' . $file->file_path),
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


    private function formatVideoUrl($url)
    {
        // لو YouTube بصيغة youtu.be
        if (str_contains($url, 'youtu.be')) {
            $id = basename($url);
            return "https://www.youtube.com/embed/{$id}";
        }

        // لو YouTube بصيغة watch?v=
        if (str_contains($url, 'watch?v=')) {
            $id = \Illuminate\Support\Str::after($url, 'watch?v=');
            // لو في &list أو &index يشيلهم
            $id = explode('&', $id)[0];
            return "https://www.youtube.com/embed/{$id}";
        }

        // لو Vimeo
        if (str_contains($url, 'vimeo.com')) {
            $id = basename(parse_url($url, PHP_URL_PATH));
            return "https://player.vimeo.com/video/{$id}";
        }

        // لو مش مدعوم يرجع نفسه
        return $url;
    }
}
