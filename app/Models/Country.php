<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Country extends Model
{
    use HasTranslations;


    protected $fillable = ['name', 'code'];
    public $translatable = ['name'];
    protected $table = 'countries';

    public function governorates()
    {
        return $this->hasMany(Governorate::class, 'country_id');
    }
}
