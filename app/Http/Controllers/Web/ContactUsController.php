<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\ContactUs;
use App\Models\Message;
use App\Models\User;

class ContactUsController extends Controller
{

    public function index()
    {
        $contactUs = Message::query()->latest()->paginate(10);
        return view('admin.pages.contactUs.show', compact('contactUs'));
    }


    public function show($id)
    {
        $contact = Message::findOrFail($id);
        $user = User::where('email', $contact->email)->first();
        return view('admin.pages.contactUs.showMessage', compact('contact', 'user'));
    }


    public function destroy($id)
    {
        $contact = Message::findOrFail($id);
        $contact->delete();
        return redirect()->route('Admin.contact_us')->with('delete', 'تم حذف الرسالة بنجاح');
    }
}
