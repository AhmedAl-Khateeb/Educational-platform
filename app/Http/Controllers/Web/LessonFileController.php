<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\LessonFile;
use Illuminate\Http\Request;

class LessonFileController extends Controller
{
    public function store(Request $request, $lessonId)
    {
        $request->validate([
            'file' => 'required|mimes:pdf,doc,docx,ppt,pptx,zip'
        ]);

        $path = $request->file('file')->store('lesson_files');

        LessonFile::create([
            'lesson_id' => $lessonId,
            'file_path' => $path,
        ]);

        return back()->with('success', 'تم رفع الملف بنجاح');
    }
}
