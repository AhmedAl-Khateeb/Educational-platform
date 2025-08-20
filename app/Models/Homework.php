<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Homework extends Model
{
    protected $fillable = [
        'lesson_id',
        'name',
        'start_time',
        'end_time',
        'degree',
    ];

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }
}
