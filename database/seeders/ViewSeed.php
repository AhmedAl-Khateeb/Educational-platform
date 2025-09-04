<?php

namespace Database\Seeders;

use App\Models\View;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ViewSeed extends Seeder
{

    public static int $count = 2;

    public function run(): void
    {
        for ($i = 0; $i < self::$count; $i++) {
            View::create([
                'title' => [
                    'ar' => 'أهلا وسهلا',
                    'en' => 'Welcome',
                ],
                'description' => [
                    'ar' => 'مرحباً بكم في منصتنا التعليمية حيث يمكنكم متابعة الدروس والكورسات بسهولة باللغة العربية.',
                    'en' => 'Welcome to our educational platform where you can easily follow lessons and courses in English.',
                ],
            ]);
        }
    }
}
