<?php

namespace Database\Seeders;

use App\Models\Lesson;
use Illuminate\Database\Seeder;

class LessonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Lesson::create([
            'course_id' => 1,
            'video_url' => 'https://example.com/video1.mp4',
        ]);

        Lesson::create([
            'course_id' => 1,
            'video_url' => 'https://example.com/video2.mp4',
        ]);
    }
}
