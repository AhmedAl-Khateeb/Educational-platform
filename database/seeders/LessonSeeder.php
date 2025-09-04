<?php

namespace Database\Seeders;

use App\Models\Lesson;
use Illuminate\Database\Seeder;

class LessonSeeder extends Seeder
{
    public static int $count = 5;

    public function run(): void
    {
        for ($i = 1; $i <= self::$count; $i++) {
            Lesson::create([
                'title' => "Lesson $i",
                'course_id' => rand(1, CourseSeeder::$count),
                'status' => true,
                'image' => 'image/blog.png',
                'video_url' => "https://example.com/video{$i}.mp4",
            ]);
        }
    }
}
