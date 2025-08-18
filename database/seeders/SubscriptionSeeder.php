<?php

namespace Database\Seeders;

use App\Enums\SubScriptionEnum;
use App\Models\SubScription;
use Illuminate\Database\Seeder;

class SubscriptionSeeder extends Seeder
{
    public static int $count = 12;

    public function run(): void
    {
        SubScription::create([
            'user_id' => 1,
            'package_id' => rand(1, PackageSeeder::$count),
            'start_date' => now(),
            'end_date' => now()->addDays(30),
            'remaining_sessions' => 10,
            'status' => SubScriptionEnum::ACTIVE
        ]);
    }
}
