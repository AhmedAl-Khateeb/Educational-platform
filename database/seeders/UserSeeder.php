<?php

namespace Database\Seeders;

use App\Enums\AuthTypeEnum;
use App\Enums\UserStatusEnum;
use App\Models\Country;
use App\Models\Governorate;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $count = 45;

        $countries = Country::pluck('id')->toArray();
        $governorates = Governorate::pluck('id')->toArray();

        // 🧑‍🎓 توليد طلاب (إعدادي)
        for ($i = 0; $i < $count; $i++) {
            User::factory()->create([
                'type' => AuthTypeEnum::STUDENT,
                'password' => Hash::make('password123'),
                'is_active' => UserStatusEnum::APPROVED,
                'child_code' => $this->generateUniqueChildCode(),
                'grade_id' => rand(1, GradeSeeder::$count),
                'section_id' => rand(1, 3), // إعدادي
                'country_id' => fake()->randomElement($countries),
                'governorate_id' => fake()->randomElement($governorates),
                'phone' => '010' . rand(10000000, 99999999),
            ]);
        }

        // 🧑‍🎓 توليد طلاب (ثانوي)
        for ($i = 0; $i < $count; $i++) {
            User::factory()->create([
                'type' => AuthTypeEnum::STUDENT,
                'password' => Hash::make('password123'),
                'is_active' =>  UserStatusEnum::APPROVED,
                'child_code' => $this->generateUniqueChildCode(),
                'grade_id' => rand(1, GradeSeeder::$count),
                'section_id' => rand(4, 6), // ثانوي
                'country_id' => fake()->randomElement($countries),
                'governorate_id' => fake()->randomElement($governorates),
                'phone' => '010' . rand(10000000, 99999999),
            ]);
        }

        // 👨‍👩‍👦 توليد أولياء أمور
        // $students = User::where('type', AuthTypeEnum::STUDENT)->get();

        // foreach ($students->take($count) as $student) {
        //     User::factory()->create([
        //         'type' => AuthTypeEnum::GUARDIAN,
        //         'password' => Hash::make('password123'),
        //         'is_active' => UserStatusEnum::APPROVED,
        //         'child_code' => $student->child_code, // رقم موبايل الطالب
        //         'grade_id' => null,
        //         'section_id' => null,
        //     ]);
        // }
    }

    private array $generatedCodes = [];

    private function generateUniqueChildCode($length = 10): string
    {
        do {
            $code = strtoupper(Str::random($length));
        } while (
            in_array($code, $this->generatedCodes) ||
            User::where('child_code', $code)->exists()
        );

        $this->generatedCodes[] = $code;
        return $code;
    }
}
