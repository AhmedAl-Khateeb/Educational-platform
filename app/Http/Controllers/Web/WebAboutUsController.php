<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\AboutUs;
use Illuminate\Http\Request;
use App\Helpers\ImageManger;

class WebAboutUsController extends Controller
{
   public function edit()
   {
      $about = AboutUs::first();
      return view('admin.pages.aboutUs.update', compact('about'));
   }

   public function update(Request $request)
   {
      $about = AboutUs::first();

      $request->validate([
         'title' => 'required|array',
         'description' => 'required|array',
         'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
      ]);

      $data = [
         'title' => $request->title,
         'description' => $request->description,
      ];

      if ($request->hasFile('image')) {
         $imageManager = new ImageManger();
         // حذف الصورة القديمة
         if ($about->image) {
            $imageManager->deleteImage('storage/' . $about->image);
         }
         // رفع الصورة الجديدة
         $path = $imageManager->uploadImage('about_us', $request->file('image'));
         $data['image'] = $path;
      }

      $about->update($data);

      return redirect()->route('about_us.update')->with('success', 'تم التعديل بنجاح');
   }
}
