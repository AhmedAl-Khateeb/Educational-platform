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
}
