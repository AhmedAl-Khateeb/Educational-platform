<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public static int $count = 10;

    public function run(): void
    {
        $images = [
            'نحو' => 'image/download-_5_.jpg',
            'صرف' => 'image/download-_6_.jpg',
            'قراءة' => 'image/download-_1_.jpg',
            'نصوص' => 'image/images',
            'أدب' => 'image/images-_1_.jpg',
            'بلاغة' => 'image/images-_2_.jpg',
        ];

        $courses = [
            [
                'name' => ['en' => 'Arabic Grammar Basics', 'ar' => 'أساسيات النحو العربي'],
                'description' => [
                    'en' => 'Learn the basics of Arabic grammar including nouns, verbs, and sentence structure.',
                    'ar' => 'تعلم أساسيات النحو العربي بما في ذلك الأسماء والأفعال وتركيب الجملة.'
                ],
                'video_url' => 'https://www.youtube.com/watch?v=nIxE6DXQgdg&list=PLFCSL6fix-ZoYpKUNL1s_RHQoQkDm65Sk'
            ],
            [
                'name' => ['en' => 'Advanced Arabic Grammar', 'ar' => 'النحو العربي المتقدم'],
                'description' => [
                    'en' => 'Master complex grammatical structures in Arabic.',
                    'ar' => 'إتقان تراكيب النحو المعقدة في اللغة العربية.'
                ],
                'video_url' => 'https://www.youtube.com/watch?v=nIxE6DXQgdg&list=PLFCSL6fix-ZoYpKUNL1s_RHQoQkDm65Sk'
            ],
            [
                'name' => ['en' => 'Arabic Morphology', 'ar' => 'الصرف العربي'],
                'description' => [
                    'en' => 'Study word formation and derivation in Arabic.',
                    'ar' => 'دراسة تكوين الكلمات واشتقاقها في اللغة العربية.'
                ],
                'video_url' => 'https://www.youtube.com/watch?v=nIxE6DXQgdg&list=PLFCSL6fix-ZoYpKUNL1s_RHQoQkDm65Sk'
            ],
            [
                'name' => ['en' => 'Arabic Reading Comprehension', 'ar' => 'فهم المقروء'],
                'description' => [
                    'en' => 'Improve your ability to understand Arabic texts.',
                    'ar' => 'حسّن قدرتك على فهم النصوص المكتوبة باللغة العربية.'
                ],
                'video_url' => 'https://www.youtube.com/watch?v=nIxE6DXQgdg&list=PLFCSL6fix-ZoYpKUNL1s_RHQoQkDm65Sk'
            ],
            [
                'name' => ['en' => 'Arabic Literature', 'ar' => 'الأدب العربي'],
                'description' => [
                    'en' => 'Explore classical and modern Arabic literature.',
                    'ar' => 'استكشف الأدب العربي الكلاسيكي والمعاصر.'
                ],
                'video_url' => 'https://www.youtube.com/watch?v=video5'
            ],
            [
                'name' => ['en' => 'Arabic Poetry Analysis', 'ar' => 'تحليل الشعر العربي'],
                'description' => [
                    'en' => 'Learn to analyze Arabic poetry, its structure, and meaning.',
                    'ar' => 'تعلم تحليل الشعر العربي من حيث التركيب والمعنى.'
                ],
                'video_url' => 'https://www.youtube.com/watch?v=b7z9SSi_hx4&list=PLFCSL6fix-ZoYpKUNL1s_RHQoQkDm65Sk&index=2'
            ],
            [
                'name' => ['en' => 'Rhetoric in Arabic', 'ar' => 'البلاغة العربية'],
                'description' => [
                    'en' => 'Understand rhetorical devices and eloquence in Arabic texts.',
                    'ar' => 'فهم الأساليب البلاغية وفصاحة النصوص العربية.'
                ],
                'video_url' => 'https://www.youtube.com/watch?v=b7z9SSi_hx4&list=PLFCSL6fix-ZoYpKUNL1s_RHQoQkDm65Sk&index=2'
            ],
            [
                'name' => ['en' => 'Arabic Texts Analysis', 'ar' => 'تحليل النصوص العربية'],
                'description' => [
                    'en' => 'Develop skills to analyze and interpret Arabic prose and poetry.',
                    'ar' => 'تطوير مهارات تحليل وتفسير النثر والشعر العربي.'
                ],
                'video_url' => 'https://www.youtube.com/watch?v=b7z9SSi_hx4&list=PLFCSL6fix-ZoYpKUNL1s_RHQoQkDm65Sk&index=2'
            ],
            [
                'name' => ['en' => 'Classical Arabic Literature', 'ar' => 'الأدب العربي الكلاسيكي'],
                'description' => [
                    'en' => 'Study classical works of Arabic literature from pre-Islamic to modern times.',
                    'ar' => 'دراسة الأعمال الكلاسيكية في الأدب العربي من الجاهلي حتى العصر الحديث.'
                ],
                'video_url' => 'https://www.youtube.com/watch?v=b7z9SSi_hx4&list=PLFCSL6fix-ZoYpKUNL1s_RHQoQkDm65Sk&index=2'
            ],
            [
                'name' => ['en' => 'Arabic Syntax Mastery', 'ar' => 'إتقان النحو العربي'],
                'description' => [
                    'en' => 'Master Arabic sentence structures and syntax rules.',
                    'ar' => 'إتقان تراكيب الجمل وقواعد النحو العربي.'
                ],
                'video_url' => 'https://www.youtube.com/watch?v=b7z9SSi_hx4&list=PLFCSL6fix-ZoYpKUNL1s_RHQoQkDm65Sk&index=2'
            ],
        ];

        foreach ($courses as $course) {
            Course::create([
                'name' => $course['name'],
                'description' => $course['description'],
                'price' => rand(50, 300),
                'image' => match ($course['name']['ar']) {
                    'أساسيات النحو العربي', 'النحو العربي المتقدم', 'إتقان النحو العربي' => $images['نحو'],
                    'الصرف العربي' => $images['صرف'],
                    'فهم المقروء' => $images['قراءة'],
                    'تحليل النصوص العربية' => $images['نصوص'],
                    'الأدب العربي', 'الأدب العربي الكلاسيكي', 'تحليل الشعر العربي' => $images['أدب'],
                    'البلاغة العربية' => $images['بلاغة'],
                    default => 'image/images.jpg',
                },

                'category_id' => 1,
                'grade_id' => rand(1, GradeSeeder::$count),
                'section_id' => rand(1, 6),
                'status' => true,
                'video_url' => $course['video_url'],
                'month' => rand(1, 12),
            ]);
        }
    }
}
