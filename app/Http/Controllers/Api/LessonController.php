<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\LessoneResource;
use App\Http\Resources\Api\LessonFileResource;
use App\Models\Lesson;
use App\Models\LessonFile;
use App\Traits\HttpResponse;

class LessonController extends Controller
{
    use HttpResponse;

    public function filePDF()
    {
        $files = LessonFile::with('lesson')->where('status', true)->latest()->get();
        return $this->successResponse(LessonFileResource::collection($files));
    }

    public function videos()
    {
        $lessons = Lesson::whereNotNull('video_url')->where('status', true)->latest()->get();
        return $this->successResponse(LessoneResource::collection($lessons));
    }
}
