<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    public static int $count = 2;

    public function run(): void
    {
        DB::table('countries')->insert([
            [
                'id' => 1,
                'name' => json_encode(['ar' => 'مصر', 'en' => 'Egypt']),
                'code' => 'EG',
            ],
            // [
            //     'id' => 2,
            //     'name' => json_encode(['ar' => 'السعودية', 'en' => 'Saudi Arabia']),
            //     'code' => 'SA',
            // ],
            // [
            //     'id' => 3,
            //     'name' => json_encode(['ar' => 'الولايات المتحدة', 'en' => 'United States']),
            //     'code' => 'US',
            // ],
            // [
            //     'id' => 4,
            //     'name' => json_encode(['ar' => 'ألمانيا', 'en' => 'Germany']),
            //     'code' => 'DE',
            // ],
            // [
            //     'id' => 5,
            //     'name' => json_encode(['ar' => 'فرنسا', 'en' => 'France']),
            //     'code' => 'FR',
            // ],
        ]);
    }
}
