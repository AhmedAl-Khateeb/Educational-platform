<?php

namespace Database\Seeders;

use App\Models\Section;
use Illuminate\Database\Seeder;

class SectionSeeder extends Seeder
{
    public function run(): void
    {
        $sections = [
            1 => [
                ['ar' => 'أولى إعدادي', 'en' => '1st Preparatory'],
                ['ar' => 'ثانية إعدادي', 'en' => '2nd Preparatory'],
                ['ar' => 'ثالثة إعدادي', 'en' => '3rd Preparatory'],
            ],
            2 => [
                ['ar' => 'أولى ثانوي', 'en' => '1st Secondary'],
                ['ar' => 'ثانية ثانوي', 'en' => '2nd Secondary'],
                ['ar' => 'ثالثة ثانوي', 'en' => '3rd Secondary'],
            ],
        ];
        foreach ($sections as $grade_id => $names) {
            foreach ($names as $name) {
                Section::create([
                    'name' => [
                        'ar' => $name,
                        'en' => $name,
                    ],
                    'grade_id' => $grade_id
                ]);
            }
        }
    }
}
