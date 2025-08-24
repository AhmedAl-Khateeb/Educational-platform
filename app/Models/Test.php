<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Test extends Model
{
    protected $table = 'tests';

    protected $fillable = [
        'name',
        'lesson_id',
    ];

    public function tests()
    {
        return $this->hasMany(TestQuestion::class, 'test_id');
    }

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }
}
