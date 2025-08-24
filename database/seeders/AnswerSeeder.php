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
            'answer' => 'A PHP Framework',
            'is_correct' => true,
        ]);

        Answer::create([
            'question_id' => 2,
            'is_correct' => true,
            'answer' => 'Model View Controller is a software design pattern.',
        ]);
    }
}
