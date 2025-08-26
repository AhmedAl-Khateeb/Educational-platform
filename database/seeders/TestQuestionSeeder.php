<?php

namespace Database\Seeders;

use App\Models\Question;
use App\Models\Test;
use App\Models\TestQuestion;
use Illuminate\Database\Seeder;

class TestQuestionSeeder extends Seeder
{
    public static int $count = 50;

    public function run(): void
    {
        $questionIds = range(1, Question::count());
        $testIds = range(1, Test::count());

        for ($i = 0; $i < self::$count; $i++) {
            TestQuestion::create([
                'test_id' => $testIds[array_rand($testIds)],
                'question_id' => $questionIds[array_rand($questionIds)],
                'status' => rand(0, 1),
            ]);
        }
    }
}
