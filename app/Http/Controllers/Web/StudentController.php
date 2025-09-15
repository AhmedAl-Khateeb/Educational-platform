<?php

namespace App\Http\Controllers\Web;

use App\Enums\AuthTypeEnum;
use App\Enums\UserStatusEnum;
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

    public function firstYearOfMiddleSchool()
    {
        $firstmiddle = User::where('type', AuthTypeEnum::STUDENT)
            ->where('is_active', UserStatusEnum::APPROVED)
            ->where('grade_id', 1)
            ->where('section_id', 1)
            ->paginate(10);

        return view('admin.pages.students.firstmiddle', compact('firstmiddle'));
    }

    public function secondYearOfMiddleSchool()
    {
        $scondeMiddle = User::where('type', AuthTypeEnum::STUDENT)
            ->where('is_active', UserStatusEnum::APPROVED)
            ->where('grade_id', 1)
            ->where('section_id', 2)
            ->paginate(10);

        return view('admin.pages.students.scondMiddle', compact('scondeMiddle'));
    }

    public function thirdYearOfMiddleSchool()
    {
        $thirdmiddle = User::where('type', AuthTypeEnum::STUDENT)
            ->where('is_active', UserStatusEnum::APPROVED)
            ->where('grade_id', 1)
            ->where('section_id', 3)
            ->paginate(10);

        return view('admin.pages.students.thirdMiddle', compact('thirdmiddle'));
    }

    public function firstYearOfScondarySchool()
    {
        $firstscondary = User::where('type', AuthTypeEnum::STUDENT)
            ->where('is_active', UserStatusEnum::APPROVED)
            ->where('grade_id', 2)
            ->where('section_id', 4)
            ->paginate(10);

        return view('admin.pages.students.firstYearOfScondarySchool', compact('firstscondary'));
    }

    public function secondYearOfScondarySchool()
    {
        $scondescondary = User::where('type', AuthTypeEnum::STUDENT)
            ->where('is_active', UserStatusEnum::APPROVED)
            ->where('grade_id', 2)
            ->where('section_id', 5)
            ->paginate(10);

        return view('admin.pages.students.secondYearOfScondarySchool', compact('scondescondary'));
    }

    public function thirdYearOfScondarySchool()
    {
        $thirdscondary = User::where('type', AuthTypeEnum::STUDENT)
            ->where('is_active', UserStatusEnum::APPROVED)
            ->where('grade_id', 2)
            ->where('section_id', 6)
            ->paginate(10);

        return view('admin.pages.students.thirdYearOfScondarySchool', compact('thirdscondary'));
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
        return redirect()->route('students.index')->with('delete', 'تم مسح الطالب بنجاح');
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
