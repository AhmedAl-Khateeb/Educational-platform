<?php

namespace App\Services\Web;

use App\Models\Course;
use Illuminate\Support\Facades\DB;

class CourseService
{
    public function createCourseWithLessons(array $data)
    {
        return DB::transaction(function () use ($data) {

            // رفع صورة الكورس
            $imagePath = isset($data['image']) ? $data['image']->store('courses', 'public') : 'default.png';

            // إنشاء الكورس
            $course = Course::create([
                'name' => $data['name'],
                'description' => $data['description'],
                'price' => $data['price'] ?? 0,
                'category_id' => $data['category_id'],
                'admin_id' => auth('admin')->id(),
                'image' => $imagePath,
                'class' => $data['class'],
            ]);

            // إضافة الدروس
            if (!empty($data['lessons'])) {
                foreach ($data['lessons'] as $lessonData) {

                    $lesson = $course->lessons()->create([
                        'video_url' => $lessonData['video_url'] ?? null,
                    ]);

                    // رفع ملفات الدرس
                    if (!empty($lessonData['files'])) {
                        foreach ($lessonData['files'] as $file) {
                            $path = $file->store('lessons', 'public');
                            $lesson->files()->create(['file_path' => $path]);
                        }
                    }
                }
            }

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
                'class' => $data['class'],
            ]);

            // تحديث الدروس
            if (!empty($data['lessons'])) {
                foreach ($data['lessons'] as $lessonData) {

                    // إذا كان هناك id موجود، حدث الدرس، وإلا أنشئ درس جديد
                    if (!empty($lessonData['id'])) {
                        $lesson = $course->lessons()->find($lessonData['id']);
                        if ($lesson) {
                            $lesson->update(['video_url' => $lessonData['video_url'] ?? null]);
                        }
                    } else {
                        $lesson = $course->lessons()->create([
                            'video_url' => $lessonData['video_url'] ?? null,
                        ]);
                    }

                    // رفع ملفات جديدة للدرس
                    if (!empty($lessonData['files'])) {
                        foreach ($lessonData['files'] as $file) {
                            $path = $file->store('lessons', 'public');
                            $lesson->files()->create(['file_path' => $path]);
                        }
                    }
                }
            }

            return $course;
        });
    }
}
