<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class View extends Model
{
    use HasTranslations;

    protected $fillable = [
        'title',
        'description'
    ];

    public $translatable = [
        'title',
        'description',
    ];

    public function section()
    {
        return $this->belongsTo(Section::class);
    }
}
