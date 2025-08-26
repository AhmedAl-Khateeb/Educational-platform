<?php

namespace Database\Seeders;

use App\Models\LessonFile;
use Illuminate\Database\Seeder;

class LessonFileSeeder extends Seeder
{
    public static int $count = 15;

    public function run(): void
    {
        for ($i = 0; $i < self::$count; $i++) {
            LessonFile::create([
                'title' => 'Notes',
                'status' => true,
                'lesson_id' => rand(1, LessonSeeder::$count),
                'file_path' => 'files/lesson1-notes.pdf',
            ]);
        }
    }
}
