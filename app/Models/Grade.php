<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Grade extends Model
{
    use HasTranslations;

    protected $fillable = ['name'];

    protected $translatable = ['name'];

    public function sections()
    {
        return $this->hasMany(Section::class);
    }
}
