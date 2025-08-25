<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = [
        'question',
        'format',
        'status',
        'bank',
        'lesson_id',
    ];

    public function answers()
    {
        return $this->hasMany(Answer::class);
    }

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }

    public function options()
    {
        return $this->hasMany(QuestionOption::class);
    }


    // Model Question
    public function studentAnswer()
    {
        return $this->hasOne(StudentHomeworkAnswer::class)
            ->where('user_id', auth()->id());
    }
}
