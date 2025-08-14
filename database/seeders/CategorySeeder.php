<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{

    public static int $count = 25;

    public function run(): void
    {
        for ($i = 0; $i < self::$count; $i++) {
            Category::create([
                'name' => [
                    'en' => 'Category ' . $i,
                    'ar' => 'الفئة ' . $i
                ]
            ]);
        }
    }
}
