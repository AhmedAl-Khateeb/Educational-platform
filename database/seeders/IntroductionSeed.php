<?php

namespace Database\Seeders;

use App\Models\Introduction;
use Illuminate\Database\Seeder;

class IntroductionSeed extends Seeder
{
    public static int $counter = 1;
    public function run(): void
    {
        for ($i = 0; $i < self::$counter; $i++) {
            Introduction::create([
                'title' => [
                    'en' => 'Welcome to Our Educational Platform',
                    'ar' => 'مرحبًا بك في منصتنا التعليمية',
                ],
                'description' => [
                    'en' => 'Discover a world of knowledge and learning opportunities with our comprehensive courses and expert instructors.',
                    'ar' => 'اكتشف عالماً من المعرفة وفرص التعلم مع دوراتنا الشاملة ومدربينا الخبراء.',
                ],
                'video' => 'https://www.youtube.com/watch?v=oXmHgiSieDc',
            ]);
        }
    }
}
