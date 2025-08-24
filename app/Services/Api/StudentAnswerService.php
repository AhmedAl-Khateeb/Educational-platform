<?php

namespace App\Services\Api;

use App\Models\StudentHomeworkAnswer;
use Illuminate\Support\Facades\Auth;

class StudentAnswerService
{
    public function submitAnswer(array $data, $homeworkId)
    {
        $data['homework_id'] = $homeworkId;
        $data['user_id'] = Auth::id();
        return StudentHomeworkAnswer::create($data);
    }

    public function studentAnswers($userId)
    {
        return StudentHomeworkAnswer::where('user_id', $userId)
            ->with(['question'])
            ->get();
    }
}
