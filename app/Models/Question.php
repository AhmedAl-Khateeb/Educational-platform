<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = [
        'question',
        'type',
        'format',
        'lesson_id'
    ];

    public function options()
    {
        return $this->hasMany(QuestionOption::class);
    }

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }
}
