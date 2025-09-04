<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentTestAnswer extends Model
{
    protected $table = 'student_test_answers';

    protected $fillable = [
        'test_id',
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

    public function test()
    {
        return $this->belongsTo(Test::class);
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

    public function homework()
    {
        return $this->belongsTo(Homework::class, 'homework_id');
    }
}
