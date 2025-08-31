<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Test;
use App\Models\Question;
use App\Models\TestQuestion;
use Illuminate\Support\Str;

class TestQuestionSeeder extends Seeder
{
    public function run(): void
    {
        $tests = Test::all();

        foreach ($tests as $test) {
            // عدد منطقي لكل نوع سؤال
            $numMCQ = rand(2, 4);
            $numTF = rand(2, 3);
            $numMatching = rand(1, 3);

            // 🔹 MCQ Questions
            for ($i = 0; $i < $numMCQ; $i++) {
                $question = Question::create([
                    'question' => "MCQ Question for Test {$test->id} - " . Str::random(5),
                    'format' => 1, // MCQ
                    'status' => 1,
                    'bank' => 0,
                ]);

                // إضافة 4 خيارات مع اختيار واحد صحيح
                for ($k = 1; $k <= 4; $k++) {
                    $question->answers()->create([
                        'answer' => "Option $k",
                        'is_correct' => ($k === 1) ? 1 : 0, // الخيار الأول صحيح
                        'options' => null,
                    ]);
                }

                TestQuestion::create([
                    'test_id' => $test->id,
                    'question_id' => $question->id,
                    'status' => 1,
                ]);
            }

            // 🔹 TRUE_FALSE Questions
            for ($i = 0; $i < $numTF; $i++) {
                $question = Question::create([
                    'question' => "True/False Question for Test {$test->id} - " . Str::random(5),
                    'format' => 2, // TRUE_FALSE
                    'status' => 1,
                    'bank' => 0,
                ]);

                // إنشاء خيارين: True و False
                $question->answers()->create([
                    'answer' => 'True',
                    'is_correct' => 1, // الخيار الصحيح
                    'options' => null,
                ]);
                $question->answers()->create([
                    'answer' => 'False',
                    'is_correct' => 0,
                    'options' => null,
                ]);

                TestQuestion::create([
                    'test_id' => $test->id,
                    'question_id' => $question->id,
                    'status' => 1,
                ]);
            }

            // 🔹 MATCHING Questions
            for ($i = 0; $i < $numMatching; $i++) {
                $question = Question::create([
                    'question' => "Matching Question for Test {$test->id} - " . Str::random(5),
                    'format' => 3, // MATCHING
                    'status' => 1,
                    'bank' => 0,
                ]);

                // إضافة 3 أزواج Left / Right مع is_correct
                for ($j = 1; $j <= 3; $j++) {
                    $question->answers()->create([
                        'answer' => "Left $j",
                        'options' => "Right $j",
                        'is_correct' => 1,
                    ]);
                }

                TestQuestion::create([
                    'test_id' => $test->id,
                    'question_id' => $question->id,
                    'status' => 1,
                ]);
            }
        }
    }
}
