<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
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
        ]);

        Course::create([
            'name' => ['en' => 'Advanced PHP', 'ar' => 'PHP متقدم'],
            'description' => ['en' => 'Deep dive into PHP advanced topics.', 'ar' => 'تعلم مواضيع متقدمة فى PHP.'],
            'price' => rand(50, 250),
            'image' => 'image/blog.png',
            'category_id' => 1,
            'grade_id' =>  rand(1, GradeSeeder::$count),
            'section_id' => rand(1, 6),
            'status' => true,
            'video_url' => 'https://www.youtube.com/watch?v=4nR8K4BzXsM',
        ]);
    }
}
