<?php

namespace Database\Seeders;

use App\Models\Homework;
use Illuminate\Database\Seeder;
use App\Models\HomeworkQuestion;
use App\Models\Question;
use Illuminate\Support\Str;

class HomeworkQuestionSeeder extends Seeder
{
    public function run(): void
    {
        $homeworks = Homework::all();

        foreach ($homeworks as $homework) {
            // MCQ
            for ($i = 0; $i < 3; $i++) {
                $question = Question::create([
                    'question' => "MCQ Homework {$homework->id} - " . Str::random(5),
                    'format' => 1,
                    'status' => 1,
                    'bank' => 0,
                ]);

                for ($k = 1; $k <= 4; $k++) {
                    $question->answers()->create([
                        'answer' => "Option $k",
                        'is_correct' => ($k === 1) ? 1 : 0,
                    ]);
                }

                HomeworkQuestion::create([
                    'homework_id' => $homework->id,
                    'question_id' => $question->id,
                    'status' => 1,
                ]);
            }

            // TRUE_FALSE
            for ($i = 0; $i < 2; $i++) {
                // TRUE_FALSE Questions
                $question = Question::create([
                    'question' => "True/False Homework {$homework->id} - " . Str::random(5),
                    'format' => 2,
                    'status' => 1,
                    'bank' => 0,
                ]);

                // إنشاء خيارات True / False في جدول answers
                $question->answers()->create([
                    'answer' => 'True',
                    'is_correct' => 1, // افترض True هو الصحيح
                ]);
                $question->answers()->create([
                    'answer' => 'False',
                    'is_correct' => 0,
                ]);

                HomeworkQuestion::create([
                    'homework_id' => $homework->id,
                    'question_id' => $question->id,
                    'status' => 1,
                ]);
            }

            // MATCHING
            for ($i = 0; $i < 2; $i++) {
                $question = Question::create([
                    'question' => "Matching Homework {$homework->id} - " . Str::random(5),
                    'format' => 3,
                    'status' => 1,
                    'bank' => 0,
                ]);

                for ($j = 1; $j <= 3; $j++) {
                    $question->answers()->create([
                        'answer' => "Left $j",
                        'options' => "Right $j",
                        'is_correct' => 1,
                    ]);
                }

                HomeworkQuestion::create([
                    'homework_id' => $homework->id,
                    'question_id' => $question->id,
                    'status' => 1,
                ]);
            }
        }
    }
}
