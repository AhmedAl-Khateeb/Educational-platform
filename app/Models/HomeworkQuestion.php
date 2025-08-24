<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeworkQuestion extends Model
{
    protected $table = 'homework_questions';
    protected $fillable = [
        'homework_id',
        'question_id',
        'status',
    ];

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }

    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    public function homework()
    {
        return $this->belongsTo(Homework::class);
    }
}
