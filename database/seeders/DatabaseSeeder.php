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
            CountrySeeder::class,
            GovernoratesTableSeeder::class,
            UserSeeder::class,
            AboutUsSeed::class,
            PrivacyPolicySeed::class,
            TermsAndConditionSeed::class,
            ContactUsSeeder::class,
            CategorySeeder::class,
            PackageSeeder::class,
            CourseSeeder::class,
            LessonSeeder::class,
            LessonFileSeeder::class,
            CommentSeeder::class,
            QuestionSeeder::class,
            AnswerSeeder::class,
            HomeworkSeeder::class,
            HomeworkQuestionSeeder::class,
            TestSeeder::class,
            TestQuestionSeeder::class,
            ViewSeed::class,
            IntroductionSeed::class,
            PermissionSeeder::class,
            AdminPermissionSeeder::class,
        ]);
    }
}
