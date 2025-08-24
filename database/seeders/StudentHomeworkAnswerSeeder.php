<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\StudentHomeworkAnswer;

class StudentHomeworkAnswerSeeder extends Seeder
{
    public function run(): void
    {
        StudentHomeworkAnswer::insert([
            [
                'homework_id' => 1,
                'question_id' => 1,
                'user_id' => 1,
                'option_id' => 2, // أو null لو جوابه نصي
                'answer' => 'My answer for question 1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'homework_id' => 1,
                'question_id' => 2,
                'user_id' => 1,
                'option_id' => 1,
                'answer' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
