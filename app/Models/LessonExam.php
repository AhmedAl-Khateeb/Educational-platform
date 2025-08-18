<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LessonExam extends Model
{
    protected $fillable = ['lesson_id', 'title', 'instructions'];

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }
}
