<?php

namespace Database\Seeders;

use App\Models\Comment;
use Illuminate\Database\Seeder;

class CommentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Comment::create([
            'course_id' => 1,
            'user_id' => 1,
            'comment' => 'Great course!',
        ]);

        Comment::create([
            'course_id' => 1,
            'user_id' => 2,
            'comment' => 'Thanks for the explanation.',
            'parent_id' => 1,
        ]);
    }
}
