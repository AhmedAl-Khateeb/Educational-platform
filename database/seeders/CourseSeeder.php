<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public static int $count = 10;
    public function run(): void
    {
        for ($i = 0; $i < self::$count; $i++) {
            Course::create([
                'name' => ['en' => 'Laravel Basics', 'ar' => 'أساسيات لارافيل'],
                'description' => ['en' => 'Learn the basics of Laravel framework.', 'ar' => 'تعلم أساسيات فريمورك لارافيل.'],
                'price' => rand(40, 340),
                'image' => 'image/blog.png',
                'category_id' => 1,
                'grade_id' => rand(1, GradeSeeder::$count),
                'section_id' =>  rand(1, 6),
                'status' => true,
                'video_url' => 'https://www.youtube.com/watch?v=4nR8K4BzXsM',
                'month' => rand(1, 12),
            ]);
        }
    }
}
