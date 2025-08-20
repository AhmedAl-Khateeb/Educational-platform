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
            'lesson_id' => 1,
            'type' => TypeQuestionEnum::ASSIGNMENT,
            'question' => 'What is Laravel?',
            'format' => FormatQuestionEnum::MCQ,
        ]);

        Question::create([
            'lesson_id' => 1,
            'type' => TypeQuestionEnum::EXAM,
            'question' => 'Explain MVC architecture.',
            'format' => FormatQuestionEnum::TEXT,
        ]);
    }
}
