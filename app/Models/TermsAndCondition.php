<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class TermsAndCondition extends Model
{
    use HasTranslations;

    protected $table = 'terms_and_conditions';

    protected $fillable = ['content'];

    protected $translatable = ['content'];
}
