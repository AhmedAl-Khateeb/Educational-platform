<?php

namespace Database\Seeders;

use App\Models\Section;
use Illuminate\Database\Seeder;

class SectionSeeder extends Seeder
{
    public function run(): void
    {
        $sections = [
            ['name' => ['en' =>  '1st Preparatory', 'ar' => 'أولى إعدادي'], 'grade_id' => 1],
            ['name' => ['en' => '2nd Preparatory', 'ar' => 'ثانية إعدادي'], 'grade_id' => 1],
            ['name' => ['en' => '3rd Preparatory', 'ar' => 'ثالثة إعدادي'], 'grade_id' => 1],

            ['name' => ['en' => '1st Secondary', 'ar' => 'أولى ثانوي'], 'grade_id' => 2,],
            ['name' => ['en' => '2nd Secondary', 'ar' => 'ثانية ثانوي'], 'grade_id' => 2],
            ['name' => ['en' => '3rd Secondary', 'ar' => 'ثالثة ثانوي'], 'grade_id' => 2],
        ];

        foreach ($sections as $section) {
            Section::create([
                'name' => $section['name'],
                'grade_id' => $section['grade_id'],
            ]);
        }
    }
}
