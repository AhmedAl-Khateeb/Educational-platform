<?php

namespace App\Traits;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Grade;
use App\Models\Homework;
use App\Models\Lesson;
use App\Models\Rating;
use App\Models\Section;
use App\Models\SubScription;

trait CourseRelation
{

    public function lessons()
    {
        return $this->hasMany(Lesson::class, 'course_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    public function averageRating()
    {
        return $this->ratings()->avg('rating');
    }


    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(SubScription::class, 'course_id',);
    }

    // public function assignments()
    // {
    //     return $this->hasMany(Homework::class);
    // }
}
