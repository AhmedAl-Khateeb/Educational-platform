<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            GradeSeeder::class,
            SectionSeeder::class,
            UserSeeder::class,
            CountrySeeder::class,
            GovernoratesTableSeeder::class,
            AboutUsSeed::class,
            PrivacyPolicySeed::class,
            TermsAndConditionSeed::class,
            ContactUsSeeder::class,
            CategorySeeder::class,
            PackageSeeder::class,
            SubscriptionSeeder::class,
            CourseSeeder::class,
            LessonSeeder::class,
            LessonFileSeeder::class,
            CommentSeeder::class,
            QuestionSeeder::class,
            // QuestionOptionSeeder::class,
            AnswerSeeder::class,
            HomeworkSeeder::class,
            HomeworkQuestionSeeder::class,
            // StudentHomeworkAnswerSeeder::class,
            TestSeeder::class,
            TestQuestionSeeder::class,
        ]);
    }
}
