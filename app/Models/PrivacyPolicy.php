<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class PrivacyPolicy extends Model
{
    use HasTranslations;

    protected $table = 'privacy_policies';

    protected $fillable = [
        'content',
    ];

    protected $translatable = [
        'content',
    ];
}
