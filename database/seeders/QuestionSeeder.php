<?php

namespace Database\Seeders;

use App\Models\Question;
use App\Enums\TypeQuestionEnum;
use App\Enums\FormatQuestionEnum;
use Illuminate\Database\Seeder;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        Question::create([
            'question' => 'What is Laravel?',
            'format' => FormatQuestionEnum::MCQ,
            'status' => true,
            'bank' => true,
        ]);

        Question::create([
            'question' => 'Explain MVC architecture.',
            'format' => FormatQuestionEnum::TEXT,
            'status' => true,
            'bank' => true,
        ]);
    }
}
