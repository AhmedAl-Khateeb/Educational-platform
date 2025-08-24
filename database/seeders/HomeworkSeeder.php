<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Homework;

class HomeworkSeeder extends Seeder
{
    public function run(): void
    {
        Homework::insert([
            [
                'lesson_id' => 1,
                'name' => 'Homework 1',
                'status' => true,
                'degree' => 20,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'lesson_id' => 2,
                'name' => 'Homework 2',
                'status' => true,
                'degree' => 25,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
