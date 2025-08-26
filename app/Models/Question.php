<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = [
        'question',
        'format',
        'status',
        'bank',
    ];


    public function answers()
    {
        return $this->hasMany(Answer::class);
    }



    // Model Question
    public function studentAnswer()
    {
        return $this->hasOne(StudentHomeworkAnswer::class)
            ->where('user_id', auth()->id());
    }
}
