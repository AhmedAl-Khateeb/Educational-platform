<?php

namespace App\Http\Controllers\Web;

use App\Helpers\ImageManger;
use App\Http\Controllers\Controller;
use App\Http\Requests\Web\LessonFileRequest;
use App\Models\Lesson;
use App\Models\LessonFile;
use Illuminate\Http\Request;

class LessonFileController extends Controller
{

    public function index()
    {
        $lesson_files = LessonFile::with('lesson')->latest()->paginate(10);
        return view('admin.pages.courses.lessonFiles.index', compact('lesson_files'));
    }

    public function create()
    {
        $lessons = Lesson::all();
        return view('admin.pages.courses.lessonFiles.create', compact('lessons'));
    }

    public function store(LessonFileRequest $request)
    {
        $filePath = (new ImageManger())->uploadPdf('lesson_pdfs', $request->file('file_path'));
        LessonFile::create([
            'lesson_id' => $request->lesson_id,
            'file_path' => $filePath,
            'title' => $request->title ?? $request->file('file_path')->getClientOriginalName(),
        ]);

        return redirect()->route('lesson_file.index')->with('Add', 'تم رفع الملف بنجاح');
    }

    public function edit($id)
    {
        $lessons = Lesson::all();
        $lesson_file = LessonFile::find($id);
        return view('admin.pages.courses.lessonFiles.update', compact('lesson_file', 'lessons'));
    }

    public function update(LessonFileRequest $request, $id)
    {
        $lesson_file = LessonFile::findOrFail($id);
        $data = [
            'lesson_id' => $request->lesson_id,
            'title'     => $request->title ?? $lesson_file->title,
        ];
        $fileManager = new ImageManger();
        if ($request->hasFile('file_path')) {
            $fileManager->deleteImage($lesson_file->file_path);
            $data['file_path'] = $fileManager->uploadPdf('lesson_pdfs', $request->file('file_path'));
        }
        $lesson_file->update($data);
        return redirect()->route('lesson_file.index')->with('edit', 'تم تحديث الملف بنجاح');
    }

    public function destroy($id)
    {
        $lesson_file = LessonFile::find($id);
        $lesson_file->delete();
        return redirect()->route('lesson_file.index')->with('delete', 'تم حذف الملف بنجاح');
    }

    public function toggleStatus($id)
    {
        $lesson = LessonFile::findOrFail($id);
        $lesson->status = !$lesson->status; // عكس الحالة الحالية
        $lesson->save();

        $message = $lesson->status ? 'تم تفعيل الدرس بنجاح' : 'تم إلغاء تفعيل الدرس بنجاح';
        return redirect()->back()->with('edit', $message);
    }
}
