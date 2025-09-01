<?php

namespace App\Models;

use App\Enums\PackagesTypeEnum;
use App\Enums\SubScriptionEnum;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class SubScription extends Model
{
    use HasTranslations;

    protected $table = 'sub_scriptions';

    protected $fillable = [
        'user_id',
        'package_id',
        'start_date',
        'end_date',
        'status',
        'course_id',
        'lesson_id',
        'month',
        'semester',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    // ✅ العلاقات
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

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }

    public function getPackageLabelAttribute(): string
    {
        return PackagesTypeEnum::getLabel($this->package_id);
    }

    // ✅ التحقق من صلاحية الاشتراك
    public function isActive(): bool
    {
        if ($this->status !== SubScriptionEnum::ACTIVE) {
            return false;
        }

        if ($this->package_id === PackagesTypeEnum::SECTION->value) {
            return true;
        }

        return now()->between($this->start_date, $this->end_date);
    }

    // ✅ استهلاك الاشتراك
    public function consume(): void
    {
        if ($this->package_id === PackagesTypeEnum::SECTION->value) {
            $this->update(['status' => SubScriptionEnum::EXPIRED]);
        }
    }
}
