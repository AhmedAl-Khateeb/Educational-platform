<?php

namespace App\Services\Web;

use App\Enums\AuthTypeEnum;
use App\Enums\UserStatusEnum;
use App\Models\User;
use App\Notifications\UserStatusChangedNotification;
use Illuminate\Http\Request;

class ParentService
{
    // StudentService
    public function index(Request $request)
    {
        $query = User::where('type', AuthTypeEnum::GUARDIAN)->where('is_active', UserStatusEnum::APPROVED);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        return $query->latest()->paginate(10);
    }


    public function waiting()
    {
        return User::where('type', AuthTypeEnum::GUARDIAN)
            ->where('is_active', UserStatusEnum::WAITING)->latest()->paginate(10);
    }

    public function rejected()
    {
        return User::where('type', AuthTypeEnum::GUARDIAN)
            ->where('is_active', UserStatusEnum::REJECTED)->latest()->paginate(10);
    }

    public function destroy($id)
    {
        return User::where('id', $id)->delete();
    }


    public function updateStatus($id, $is_active)
    {
        $available = array_map(fn($s) => $s->value, UserStatusEnum::getAvailable());

        if (!in_array($is_active, $available)) {
            throw new \InvalidArgumentException('Invalid status value');
        }

        $student = User::findOrFail($id);
        $student->is_active = $is_active;
        $student->save();

        if ($student->email) {
            $student->notify(new UserStatusChangedNotification($is_active));
        } else {
            $student->notify(new UserStatusChangedNotification($is_active));
        }

        return $student;
    }


    public function update(Request $request, $id)
    {
        $request->validated();
        $student = User::findOrFail($id);
        $student->update($request->validated());
        return redirect()->route('students.index')->with('edit', 'تم تعديل بيانات الطالب بنجاح');
    }
}
