<?php

namespace App\Services\Web;

use App\Models\Course;
use Illuminate\Support\Facades\DB;

class CourseService
{
    public function createCourseWithLessons(array $data)
    {
        return DB::transaction(function () use ($data) {

            $imagePath = isset($data['image']) ? $data['image']->store('courses', 'public') : 'default.png';

            $course = Course::create([
                'name' => $data['name'],
                'description' => $data['description'],
                'price' => $data['price'] ?? 0,
                'category_id' => $data['category_id'],
                'grade_id' => $data['grade_id'] ?? null,
                'section_id' => $data['section_id'] ?? null,
                'video_url' => $data['video_url'] ?? null, // الفيديو هنا مباشرة
                'status' => $data['status'] ?? 1,
                'image' => $imagePath,
                'month' => $data['month'] ?? null,
                'semester' => $data['semester'] ?? null,
            ]);

            return $course;
        });
    }

    public function updateCourseWithLessons($course, array $data)
    {
        return DB::transaction(function () use ($course, $data) {

            // تحديث صورة الكورس إذا تم رفع جديدة
            if (isset($data['image'])) {
                $imagePath = $data['image']->store('courses', 'public');
                $course->update(['image' => $imagePath]);
            }

            // تحديث بيانات الكورس الأساسية
            $course->update([
                'name' => $data['name'],
                'description' => $data['description'],
                'price' => $data['price'] ?? 0,
                'category_id' => $data['category_id'],
                'grade_id' => $data['grade_id'] ?? null,
                'section_id' => $data['section_id'] ?? null,
                'video_url' => $data['video_url'] ?? null,
                'status' => $data['status'] ?? 1,
                'month' => $data['month'] ?? null,
                'semester' => $data['semester'] ?? null,
            ]);

            // تحديث الدروس
            // if (!empty($data['lessons'])) {
            //     foreach ($data['lessons'] as $lessonData) {

            //         if (!empty($lessonData['id'])) {
            //             $lesson = $course->lessons()->find($lessonData['id']);
            //             if ($lesson) {
            //                 $lesson->update(['video_url' => $lessonData['video_url'] ?? null]);
            //             }
            //         } else {
            //             $lesson = $course->lessons()->create([
            //                 'video_url' => $lessonData['video_url'] ?? null,
            //             ]);
            //         }

            //         // رفع ملفات جديدة للدرس
            //         if (!empty($lessonData['files'])) {
            //             foreach ($lessonData['files'] as $file) {
            //                 $path = $file->store('lessons', 'public');
            //                 $lesson->files()->create(['file_path' => $path]);
            //             }
            //         }
            //     }
            // }

            return $course;
        });
    }
}
