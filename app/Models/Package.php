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
    ];

    public $translatable = ['name'];


    public function subscriptions()
    {
        return $this->hasMany(SubScription::class);
    }
}
