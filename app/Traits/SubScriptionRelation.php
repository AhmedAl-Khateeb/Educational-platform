<?php

namespace App\Traits;

use App\Models\Course;
use App\Models\Package;
use App\Models\User;

trait SubScriptionRelation
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
