<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Package extends Model
{
    use HasTranslations;

    protected $table = 'packages';

    protected $fillable = [
        'name',
        'duration',
        'price',
        // 'grade_id',
        // 'section_id'
    ];

    public $translatable = ['name'];


    public function subscriptions()
    {
        return $this->hasMany(SubScription::class);
    }

    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function section()
    {
        return $this->belongsTo(Section::class);
    }
}
