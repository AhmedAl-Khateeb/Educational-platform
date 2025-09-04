<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Introduction extends Model
{
    use HasTranslations;

    protected $fillable =
    [
        'title',
        'description',
        'video'
    ];

    public $translatable = [
        'title',
        'description',
    ];
}
