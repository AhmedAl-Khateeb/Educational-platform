<?php

namespace Database\Seeders;

use App\Models\Test;
use Illuminate\Database\Seeder;

class TestSeeder extends Seeder
{

    public static int $count = 20;

    public function run(): void
    {
        $lessonIds = \App\Models\Lesson::pluck('id')->toArray();

        for ($i = 0; $i < self::$count; $i++) {
            Test::create([
                'name' => 'Test ' . $i,
                'lesson_id' => $lessonIds[array_rand($lessonIds)]
            ]);
        }
    }
}
