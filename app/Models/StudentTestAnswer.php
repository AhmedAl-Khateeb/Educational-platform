<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentTestAnswer extends Model
{
    protected $table = 'student_test_answers';

    protected $fillable = [
        'test_question_id',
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

    public function testQuestion()
    {
        return $this->belongsTo(TestQuestion::class, 'test_question_id');
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
