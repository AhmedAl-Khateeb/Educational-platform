<?php

namespace Database\Seeders;

use App\Models\Answer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AnswerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Answer::create([
            'question_id' => 1,
            'option_id' => 1,
            'user_id' => 1,
            'answer' => 'A PHP Framework',
        ]);

        Answer::create([
            'question_id' => 2,
            'user_id' => 2,
            'answer' => 'Model View Controller is a software design pattern.',
        ]);
    }
}
