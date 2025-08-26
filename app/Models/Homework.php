<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Homework extends Model
{
    protected $table = 'homeworks';
    protected $fillable = [
        'lesson_id',
        'name',
        'status',
        'degree',
        'dateline',
        'description',
    ];

    protected $dates = ['dateline'];

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }

    public function homeworkQuestions()
    {
        return $this->hasMany(HomeworkQuestion::class);
    }

    public function answers()
    {
        return $this->hasMany(StudentHomeworkAnswer::class);
    }

    public function questions()
    {
        return $this->belongsToMany(
            Question::class,
            'homework_questions',
            'homework_id',
            'question_id'
        )->withTimestamps();
    }
}
