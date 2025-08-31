<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Homework;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class HomeworkSeeder extends Seeder
{
    public static int $count = 10;

    public function run(): void
    {
        $homeworks = [];

        for ($i = 1; $i <= self::$count; $i++) {
            $homeworks[] = [
                'lesson_id'   => rand(1, LessonSeeder::$count),
                'name'        => "Homework $i",
                'status'      => true,
                'degree'      => rand(5, 30),
                'dateline'    => Carbon::now()->addDays(rand(1, 30)),
                'description' => 'This is a description for Test ' . $i,
                'created_at'  => now(),
                'updated_at'  => now(),
            ];
        }

        DB::table('homeworks')->insert($homeworks);
    }
}
