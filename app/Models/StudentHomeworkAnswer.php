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
        'answer_id',
        'is_correct_id',
        'degree',
    ];

    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    public function homework()
    {
        return $this->belongsTo(Homework::class, 'homework_id');
    }

    public function test()
    {
        return $this->belongsTo(Test::class, 'test_id');
    }


    public function student()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function answer()
    {
        return $this->belongsTo(Answer::class);
    }

    public function isCorrect()
    {
        return $this->belongsTo(Answer::class, 'is_correct_id');
    }
}
