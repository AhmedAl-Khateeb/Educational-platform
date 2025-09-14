<?php

namespace Database\Seeders;

use App\Enums\PackagesTypeEnum;
use App\Models\Package;
use App\Models\Grade;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        $prices = [
            1 => ['section' => 50, 'monthly' => 100, 'term' => 250], // Preparatory
            2 => ['section' => 80, 'monthly' => 160, 'term' => 300], // Secondary
        ];


        $grades = Grade::with('sections')->get();

        foreach ($grades as $grade) {
            foreach ($grade->sections as $section) {
                Package::create([
                    'name' => ['en' => 'Section', 'ar' => 'حصه'],
                    'duration' => PackagesTypeEnum::SECTION,
                    'price' => $prices[$grade->id]['section'],
                    // 'grade_id' => $grade->id,
                    // 'section_id' => $section->id,
                ]);

                Package::create([
                    'name' => ['en' => 'Monthly', 'ar' => 'شهر'],
                    'duration' => PackagesTypeEnum::MONTHLY,
                    'price' => $prices[$grade->id]['monthly'],
                    // 'grade_id' => $grade->id,
                    // 'section_id' => $section->id,
                ]);

                Package::create([
                    'name' => ['en' => 'Term', 'ar' => 'الترم'],
                    'duration' => PackagesTypeEnum::TERM,
                    'price' => $prices[$grade->id]['term'],
                    // 'grade_id' => $grade->id,
                    // 'section_id' => $section->id,
                ]);
            }
        }
    }
}
