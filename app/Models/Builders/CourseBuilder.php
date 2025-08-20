<?php

namespace App\Models\Builders;

use Illuminate\Database\Eloquent\Builder;

class CourseBuilder extends Builder
{
    public function withAllDetails()
    {
        return $this->select([
            'id',
            'name',
            'price',
            'image',
            'rating',
            'admin_id',
            'category_id',
            'grade_id',
            'section_id',
        ])->with([
            'grade',
            'section',
            'admin',
            'category',
            'ratings'
        ]);
    }


    public function withFullDetails()
    {
        return $this->select([
            'id',
            'name',
            'description',
            'price',
            'rating',
            'image',
            'admin_id',
            'category_id',
            'grade_id',
            'section_id',
        ])->with([
            'admin',
            'category',
            'grade',
            'section',
            'comments',
            'lessons.files',
            'lessons.exams',
            'lessons.assignments',
            'ratings'
        ]);
    }
}
