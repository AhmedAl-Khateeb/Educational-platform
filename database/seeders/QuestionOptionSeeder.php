<?php

namespace Database\Seeders;

use App\Models\QuestionOption;
use Illuminate\Database\Seeder;

class QuestionOptionSeeder extends Seeder
{
    public function run(): void
    {
        QuestionOption::create([
            'question_id' => 1,
            'option_text' => 'A PHP Framework',
            'is_correct' => true,
        ]);

        QuestionOption::create([
            'question_id' => 1,
            'option_text' => 'A Database',
            'is_correct' => false,
        ]);
    }
}
