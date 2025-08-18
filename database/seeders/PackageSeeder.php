<?php

namespace Database\Seeders;

use App\Enums\PackagesTypeEnum;
use App\Models\Package;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    public static int $count = 3;

    public function run(): void
    {
        Package::create([
            'name' => [
                'en' => 'Basic',
                'ar' => 'اساسي'
            ],
            'duration' => PackagesTypeEnum::SECTION,
            'price' => rand(50, 250),
        ]);
        Package::create([
            'name' => [
                'en' => 'Basic',
                'ar' => 'اساسي'
            ],
            'duration' => PackagesTypeEnum::MONTHLY,
            'price' => rand(50, 250),
        ]);
        Package::create([
            'name' => [
                'en' => 'Basic',
                'ar' => 'اساسي'
            ],
            'duration' => PackagesTypeEnum::TERM,
            'price' => rand(50, 250),
        ]);
    }
}
