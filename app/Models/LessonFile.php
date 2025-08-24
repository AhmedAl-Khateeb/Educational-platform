<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LessonFile extends Model
{
    protected $fillable = [
        'lesson_id',
        'file_path',
        'title',
        'status',
    ];

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }
}
