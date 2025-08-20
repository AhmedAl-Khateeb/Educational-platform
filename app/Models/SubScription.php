<?php

namespace App\Models;

use App\Enums\PackagesTypeEnum;
use App\Enums\SubScriptionEnum;
use App\Traits\SubScriptionRelation;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class SubScription extends Model
{
    use HasTranslations, SubScriptionRelation;

    protected $table = 'sub_scriptions';

    protected $fillable = [
        'user_id',
        'package_id',
        'start_date',
        'end_date',
        'remaining_sessions',
        'status',
        'course_id',
        'subscriber',
    ];


    public function isActive(): bool
    {
        if ($this->status !== SubScriptionEnum::ACTIVE) {
            return false;
        }

        // بالحصة (حصة واحدة)
        if ($this->package->duration === PackagesTypeEnum::SECTION) {
            return $this->remaining_sessions > 0;
        }

        // الشهر أو الترم
        return now()->between($this->start_date, $this->end_date);
    }

    public function consume(): void
    {
        if ($this->package->duration === PackagesTypeEnum::SECTION) {
            $this->decrement('remaining_sessions');

            if ($this->remaining_sessions <= 0) {
                $this->update(['status' => SubScriptionEnum::EXPIRED]);
            }
        }
    }

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];
}
