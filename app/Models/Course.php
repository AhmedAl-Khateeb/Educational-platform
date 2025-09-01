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
        'month',
        'semester',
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

        // 1️⃣ اشتراك بالحصة (على مستوى الدروس)
        $sectionSubscription = SubScription::where('user_id', $userId)
            ->where('status', SubScriptionEnum::ACTIVE->value)
            ->where('package_id', PackagesTypeEnum::SECTION->value)
            ->whereIn('lesson_id', $this->lessons->pluck('id')) // نشوف دروس الكورس الحالي
            ->exists();

        if ($sectionSubscription) {
            return 1;
        }

        // 2️⃣ اشتراك شهري أو ترم (على مستوى كل الكورسات)
        $globalSubscription = SubScription::where('user_id', $userId)
            ->where('status', SubScriptionEnum::ACTIVE->value)
            ->whereIn('package_id', [
                PackagesTypeEnum::MONTHLY->value,
                PackagesTypeEnum::TERM->value,
            ])
            ->exists();

        return $globalSubscription ? 1 : 0;
    }


    protected $appends = ['subscriber'];
}
