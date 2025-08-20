<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeworkQuestion extends Model
{
    protected $fillable = [
        'homework_id',
        'question_id'
    ];

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }
}
