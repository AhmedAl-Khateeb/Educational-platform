<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    protected $fillable = ['course_id', 'video_url'];

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function files()
    {
        return $this->hasMany(LessonFile::class);
    }

    public function exams()
    {
        return $this->hasMany(LessonExam::class);
    }

    public function assignments()
    {
        return $this->hasMany(LessonAssignment::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}
