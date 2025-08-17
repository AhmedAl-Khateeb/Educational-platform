<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Governorate extends Model
{
    use HasTranslations;

    protected $fillable = ['country_id', 'name', 'code'];

    public $translatable = ['name'];

    public function country()
    {
        return $this->belongsTo(Country::class);
    }
}
