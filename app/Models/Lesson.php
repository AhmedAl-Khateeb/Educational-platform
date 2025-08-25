<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    protected $fillable = [
        'course_id',
        'video_url',
        'title',
        'image',
        'status',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function files()
    {
        return $this->hasMany(LessonFile::class);
    }

    public function homeworks()
    {
        return $this->hasMany(Homework::class, 'lesson_id');
    }


    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    public function answers()
    {
        return $this->hasMany(Answer::class);
    }

    public function questionOptions()
    {
        return $this->hasMany(QuestionOption::class);
    }

    public function homeworkQuestions()
    {
        return $this->hasMany(HomeworkQuestion::class);
    }

    public function studentHomeworkAnswers()
    {
        return $this->hasMany(StudentHomeworkAnswer::class);
    }


    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function tests()
    {
        return $this->hasMany(Test::class, 'lesson_id');
    }
}
