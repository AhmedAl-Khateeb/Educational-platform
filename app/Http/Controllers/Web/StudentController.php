<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\StudentRequest;
use App\Models\Country;
use App\Models\Governorate;
use App\Models\User;
use App\Services\Web\StudentService;
use App\Traits\HttpResponse;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    use HttpResponse;

    public function __construct(private readonly StudentService $studentService) {}

    public function index(Request $request)
    {
        $students = $this->studentService->index($request);
        return view('admin.pages.students.index', compact('students'));
    }

    public function edit($id)
    {
        $student = User::findOrFail($id);
        $countries = Country::all();
        $governorates = Governorate::all();

        return view('admin.pages.students.edit', compact('student', 'countries', 'governorates'));
    }

    public function waiting()
    {
        $students = $this->studentService->waiting();
        return view('admin.pages.students.waiting', compact('students'));
    }

    public function rejected()
    {
        $students = $this->studentService->rejected();
        return view('admin.pages.students.rejected', compact('students'));
    }


    public function destroy($id)
    {
        $this->studentService->destroy($id);
        return redirect()->route('students.index')->with('success', 'Student deleted successfully');
    }


    public function changeStatus(Request $request, $id)
    {
        $request->validate([
            'is_active' => 'required|in:' . implode(',', array_map(
                fn($status) => $status->value,
                \App\Enums\UserStatusEnum::getAvailable()
            ))
        ]);

        $this->studentService->updateStatus($id, $request->is_active);

        return back()->with('edit', 'تم تحديث الحالة بنجاح');
    }

    public function update(StudentRequest $request, $id)
    {
        $request->validated();
        $this->studentService->update($request, $id);
        return redirect()->route('students.index')->with('edit', 'تم تعديل بيانات الطالب بنجاح');
    }
}
