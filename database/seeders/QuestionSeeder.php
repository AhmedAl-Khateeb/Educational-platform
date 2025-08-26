<?php

namespace Database\Seeders;

use App\Models\Question;
use App\Enums\FormatQuestionEnum;
use Database\Seeders\LessonSeeder;
use Illuminate\Database\Seeder;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        // MCQ - 5 أسئلة مع خيارات
        for ($i = 1; $i <= 5; $i++) {
            Question::create([
                'question' => "MCQ Question $i: What is Laravel?",
                'format' => FormatQuestionEnum::MCQ,
                'status' => true,
                'bank' => true,
            ]);
        }
        for ($i = 1; $i <= 4; $i++) {
            Question::create([
                'question' => "MATCHING Question $i: Match PHP functions with their descriptions.",
                'format' => FormatQuestionEnum::MATCHING,
                'status' => true,
                'bank' => true,
            ]);
        }

        // TEXT - 3 أسئلة بدون خيارات
        for ($i = 1; $i <= 3; $i++) {
            Question::create([
                'question' => "TEXT Question $i: Explain MVC architecture.",
                'format' => FormatQuestionEnum::TEXT,
                'status' => true,
                'bank' => true,
            ]);
        }

        // TRUE_FALSE - 3 أسئلة بدون خيارات
        for ($i = 1; $i <= 3; $i++) {
            Question::create([
                'question' => "TRUE_FALSE Question $i: PHP is a server-side language?",
                'format' => FormatQuestionEnum::TRUE_FALSE,
                'status' => true,
                'bank' => true,
            ]);
        }
    }
}
