<?php

namespace App\Services\Web;

use App\Models\Cource;
use Illuminate\Support\Facades\DB;

class CourseService
{
    public function createCourseWithLessons(array $data)
    {
        return DB::transaction(function () use ($data) {

            // 1. إنشاء كورس
            $course = Cource::create([
                'name'        => $data['name'],
                'description' => $data['description'] ?? null,
                'price'       => $data['price'] ?? 0,
                'category_id' => $data['category_id'],
                'admin_id'    => auth()->id(), // الادمن الحالي
            ]);

            // 2. إنشاء دروس (لو موجودة)
            if (!empty($data['lessons'])) {
                foreach ($data['lessons'] as $lessonData) {
                    $lesson = $course->lessons()->create([
                        'video_url' => $lessonData['video_url'] ?? null,
                    ]);

                    // 3. ملفات
                    if (!empty($lessonData['files'])) {
                        foreach ($lessonData['files'] as $filePath) {
                            $lesson->files()->create(['file_path' => $filePath]);
                        }
                    }

                    // 4. امتحانات
                    if (!empty($lessonData['exams'])) {
                        foreach ($lessonData['exams'] as $examData) {
                            $lesson->exams()->create([
                                'title'        => $examData['title'],
                                'instructions' => $examData['instructions'] ?? null,
                            ]);
                        }
                    }

                    // 5. واجبات
                    if (!empty($lessonData['assignments'])) {
                        foreach ($lessonData['assignments'] as $assignData) {
                            $lesson->assignments()->create([
                                'title'       => $assignData['title'],
                                'description' => $assignData['description'] ?? null,
                                'deadline'    => $assignData['deadline'] ?? null,
                            ]);
                        }
                    }
                }
            }

            return $course;
        });
    }
}
