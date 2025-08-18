<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LessonAssignment extends Model
{
    protected $fillable = ['lesson_id', 'title', 'description', 'deadline'];

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }
}
