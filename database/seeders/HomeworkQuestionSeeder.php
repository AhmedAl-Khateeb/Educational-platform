<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HomeworkQuestion;

class HomeworkQuestionSeeder extends Seeder
{
    public function run(): void
    {
        HomeworkQuestion::insert([
            ['homework_id' => 1, 'question_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['homework_id' => 1, 'question_id' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['homework_id' => 2, 'question_id' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
