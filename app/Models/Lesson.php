<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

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



    public function getVideoIframeAttribute()
    {
        if (!$this->video_url) {
            return null;
        }

        $url = $this->video_url;

        // 🟢 لو الرابط YouTube
        if (Str::contains($url, 'youtu.be')) {
            $id = basename($url);
            return '<iframe width="560" height="315" src="https://www.youtube.com/embed/' . $id . '" frameborder="0" allowfullscreen></iframe>';
        }

        if (Str::contains($url, 'watch?v=')) {
            $id = Str::after($url, 'watch?v=');
            return '<iframe width="560" height="315" src="https://www.youtube.com/embed/' . $id . '" frameborder="0" allowfullscreen></iframe>';
        }

        // 🟢 لو الرابط Vimeo
        if (Str::contains($url, 'vimeo.com')) {
            $id = basename(parse_url($url, PHP_URL_PATH));
            return '<iframe src="https://player.vimeo.com/video/' . $id . '" width="640" height="360" frameborder="0" allowfullscreen></iframe>';
        }

        // مش مدعوم
        return null;
    }
}
