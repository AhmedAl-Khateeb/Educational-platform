<?php

namespace App\Models;

use App\Enums\PackagesTypeEnum;
use App\Enums\SubScriptionEnum;
use App\Models\Builders\CourseBuilder;
use App\Traits\CourseRelation;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Course extends Model
{
    use HasTranslations, CourseRelation;

    protected $table = 'courses';

    protected $fillable = [
        'image',
        'name',
        'description',
        'price',
        'category_id',
        'grade_id',
        'section_id',
        'status',
        'video_url',
    ];

    public $translatable = ['name', 'description'];


    public function newEloquentBuilder($query)
    {
        return new CourseBuilder($query);
    }

    public function getSubscriberAttribute()
    {
        $userId = auth('sanctum')->id();

        if (!$userId) {
            return 0;
        }

        return $this->subscriptions()
            ->where('user_id', $userId)
            ->where('status', SubScriptionEnum::ACTIVE)
            ->whereIn('package_id', PackagesTypeEnum::getAvailable())
            ->where(function ($q) {
                $q->where('course_id', $this->id)
                    ->orWhereNull('course_id');
            })
            ->exists() ? 1 : 0;
    }


    protected $appends = ['subscriber'];
}
