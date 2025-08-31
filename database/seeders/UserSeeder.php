<?php

namespace Database\Seeders;

use App\Enums\AuthTypeEnum;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public static int $counter = 2;

    public function run(): void
    {
        // توليد طلاب
        for ($i = 0; $i < self::$counter; $i++) {
            User::factory()->create([
                'type' => AuthTypeEnum::STUDENT,
                'password' => Hash::make('password123'),
                'is_active' => true,
                'child_code' => null,
                'grade_id' => rand(1, GradeSeeder::$count),
                'section_id' => rand(1, 6),
            ]);
        }

        // توليد أولياء أمور (أباء)
        for ($i = 0; $i < self::$counter; $i++) {
            $student = User::where('type', AuthTypeEnum::STUDENT)->inRandomOrder()->first();

            User::factory()->create([
                'type' => AuthTypeEnum::GUARDIAN,
                'password' => Hash::make('password123'),
                'is_active' => true,
                'child_code' => $student ? $student->phone : null, // ربط برقم هاتف الطالب
                'grade_id' => null,
                'section_id' => null,
            ]);
        }
    }
}
