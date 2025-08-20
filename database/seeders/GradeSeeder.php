<?php

namespace Database\Seeders;

use App\Models\Grade;
use Illuminate\Database\Seeder;

class GradeSeeder extends Seeder
{
    public static int $count = 2;

    public function run(): void
    {
        $grades = [
            ['ar' => 'الإعدادية', 'en' => 'Preparatory'],
            ['ar' => 'الثانوية', 'en' => 'Secondary'],
        ];

        foreach ($grades as $grade) {
            Grade::create([
                'name' => [
                    'ar' => $grade['ar'],
                    'en' => $grade['en'],
                ]
            ]);
        }
    }
}
