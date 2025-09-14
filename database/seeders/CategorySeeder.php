<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['ar' => 'النحو', 'en' => 'Grammar'],
            ['ar' => 'الصرف', 'en' => 'Morphology'],
            ['ar' => 'الإملاء', 'en' => 'Spelling'],
            ['ar' => 'البلاغة', 'en' => 'Rhetoric'],
            ['ar' => 'الأدب العربي', 'en' => 'Arabic Literature'],
            ['ar' => 'الخط', 'en' => 'Calligraphy'],
            ['ar' => 'القراءة', 'en' => 'Reading'],
            ['ar' => 'الاستماع', 'en' => 'Listening'],
            ['ar' => 'التعبير', 'en' => 'Expression/Writing'],
            ['ar' => 'المفردات', 'en' => 'Vocabulary'],
        ];

        foreach ($categories as $cat) {
            Category::create([
                'name' => [
                    'ar' => $cat['ar'],
                    'en' => $cat['en']
                ]
            ]);
        }
    }
}
