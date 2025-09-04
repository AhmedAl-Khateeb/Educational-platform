<?php

namespace App\Services\Api;

use App\Models\Homework;
use App\Models\StudentHomeworkAnswer;
use App\Models\User;

class HomeworkService
{
    public function index()
    {
        $user = auth()->user();

        $homeworks = Homework::with(['questions.answers'])
            ->where('status', true)
            ->whereHas('lesson', function ($q) use ($user) {
                $q->whereHas('course', function ($q2) use ($user) {
                    $q2->where('grade_id', $user->grade_id)
                        ->where('section_id', $user->section_id)
                        ->where('status', true);
                })->where('status', true);
            })
            ->paginate(10);

        return $homeworks;
    }


    public function show($id, $userId)
    {
        $user = User::findOrFail($userId);

        if (StudentHomeworkAnswer::where('homework_id', $id)
            ->where('user_id', $userId)
            ->exists()
        ) {
            throw new \Exception('لقد تم حل هذا الواجب مسبقًا.');
        }

        $homework = Homework::with(['questions.answers'])
            ->where('status', true)
            ->whereHas('lesson.course', function ($q) use ($user) {
                $q->where('grade_id', $user->grade_id)
                    ->where('section_id', $user->section_id)
                    ->where('status', true);
            })
            ->findOrFail($id);

        return $homework;
    }


    public function store(array $data)
    {
        return Homework::create($data);
    }


    public function update(array $data, $id)
    {
        $homework = Homework::findOrFail($id);
        $homework->update($data);
        return $homework;
    }

    public function destroy($id)
    {
        Homework::findOrFail($id)->delete();
        return response()->json(['message' => 'Homework deleted']);
    }
}
