<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\ParentRequest;
use App\Models\User;
use App\Services\Web\ParentService;
use Illuminate\Http\Request;

class ParentController extends Controller
{
    public function __construct(private readonly ParentService $parentService) {}

    public function index(Request $request)
    {
        $parents = $this->parentService->index($request);
        return view('admin.pages.parents.index', compact('parents'));
    }

    public function edit($id)
    {
        $student = User::findOrFail($id);
        return view('admin.pages.parents.edit', compact('student'));
    }

    public function waiting()
    {
        $parents = $this->parentService->waiting();
        return view('admin.pages.parents.waiting', compact('parents'));
    }

    public function rejected()
    {
        $parents = $this->parentService->rejected();
        return view('admin.pages.parents.rejected', compact('parents'));
    }


    public function destroy($id)
    {
        $this->parentService->destroy($id);
        return redirect()->route('parents.index')->with('success', 'Student deleted successfully');
    }


    public function changeStatus(Request $request, $id)
    {
        $request->validate([
            'is_active' => 'required|in:' . implode(',', array_map(
                fn($status) => $status->value,
                \App\Enums\UserStatusEnum::getAvailable()
            ))
        ]);

        $this->parentService->updateStatus($id, $request->is_active);

        return back()->with('edit', 'تم تحديث الحالة بنجاح');
    }

    public function update(ParentRequest $request, $id)
    {
        $request->validated();
        $this->parentService->update($request, $id);
        return redirect()->route('parents.index')->with('edit', 'تم تعديل بيانات الطالب بنجاح');
    }
}
