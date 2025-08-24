<?php

namespace Database\Seeders;

use App\Models\LessonFile;
use Illuminate\Database\Seeder;

class LessonFileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        LessonFile::create([
            'title' => 'Notes',
            'status' => true,
            'lesson_id' => 1,
            'file_path' => 'files/lesson1-notes.pdf',
        ]);

        LessonFile::create([
            'lesson_id' => 2,
            'title' => 'Assignment',
            'status' => true,
            'file_path' => 'files/lesson2-assignment.docx',
        ]);
    }
}
