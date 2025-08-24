<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentHomeworkAnswer extends Model
{
    protected $table = 'student_homework_answers';

    protected $fillable = [
        'homework_id',
        'user_id',
        'question_id',
        'option_id',
        'answer',
    ];


    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    public function option()
    {
        return $this->belongsTo(QuestionOption::class);
    }

    public function homework()
    {
        return $this->belongsTo(Homework::class, 'homework_id');
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
