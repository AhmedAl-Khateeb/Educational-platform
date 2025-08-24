<?php

namespace Database\Seeders;

use App\Models\Lesson;
use Illuminate\Database\Seeder;

class LessonSeeder extends Seeder
{

    public static int $count = 10;
    public function run(): void
    {
        Lesson::create([
            'title' => 'Lesson 1',
            'course_id' => 1,
            'status' => true,
            'image' => 'image/blog.png',
            'video_url' => 'https://example.com/video1.mp4',
        ]);

        Lesson::create([
            'title' => 'Lesson 1',
            'course_id' => 1,
            'image' => 'image/blog.png',
            'status' => true,
            'video_url' => 'https://example.com/video2.mp4',
        ]);
    }
}
