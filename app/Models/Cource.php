<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Cource extends Model
{
    use HasTranslations;

    protected $table = 'courses';

    protected $fillable = ['image', 'name', 'description', 'price', 'category_id', 'admin_id'];

    public $translatable = ['name', 'description'];

    public function lessons()
    {
        return $this->hasMany(Lesson::class, 'course_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }
}
