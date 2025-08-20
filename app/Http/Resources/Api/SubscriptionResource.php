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
            'end_date' => $this->end_date ?? '',
            'remaining_sessions' => $this->remaining_sessions ?? '',
            'status' => SubScriptionEnum::getLabel($this->status),

            // بيانات الكورس مع الدروس
            'course' => $this->course ? [
                'id' => $this->course->id,
                'name' => $this->course->getTranslation('name', app()->getLocale()),
                'description' => $this->course->getTranslation('description', app()->getLocale()),
                'price' => $this->course->price,
                'image' => $this->course->image,
                'teacher' => $this->course->admin->name ?? '',
                'grade' => $this->course->grade->name ?? '',
                'section' => $this->course->section->name ?? '',
                'comments_count' => $this->course ? $this->course->comments()->count() : 0,
                'category_id' => $this->course ? $this->course->category_id : '',
                'category' => $this->course ? $this->course->category->name ?? '' : '',
                'views' => $this->course->views,

                // جلب الدروس مع الملفات والامتحانات والواجبات
                'lessons' => $this->course->lessons->map(function ($lesson) {
                    return [
                        'id' => $lesson->id,
                        'videos' => [
                            $lesson->video_url
                                ? (str_starts_with($lesson->video_url, 'http')
                                    ? $lesson->video_url
                                    : url($lesson->video_url))
                                : '',
                        ],
                        'files' => $lesson->files->map(function ($file) {
                            return [
                                'id' => $file->id,
                                'file_path' => $file->file_path,
                            ];
                        }),
                        'exams' => $lesson->exams->map(function ($exam) {
                            return [
                                'id' => $exam->id,
                                'title' => $exam->title,
                                'file' => $exam->file_path,
                            ];
                        }),
                        'assignments' => $lesson->assignments->map(function ($assignment) {
                            return [
                                'id' => $assignment->id,
                                'title' => $assignment->title,
                                'file' => $assignment->file_path,
                            ];
                        }),
                    ];
                }),
            ] : [],
        ];
    }
}
