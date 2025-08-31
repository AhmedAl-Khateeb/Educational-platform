<?php

namespace Database\Seeders;

use App\Models\Lesson;
use App\Models\Test;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class TestSeeder extends Seeder
{

    public static int $count = 10;

    public function run(): void
    {
        $lessonIds = Lesson::pluck('id')->toArray();

        for ($i = 0; $i < self::$count; $i++) {
            Test::create([
                'name' => 'Test ' . $i,
                'lesson_id' => $lessonIds[array_rand($lessonIds)],
                'start_time' => Carbon::now(),
                'end_time' => Carbon::now()->addHour(),
                'description' => 'This is a description for Test ' . $i,
            ]);
        }
    }
}
