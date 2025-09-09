<?php

namespace App\Models;

use App\Enums\AuthTypeEnum;
use App\Enums\StudentPhotoEnum;
use App\Helpers\MediaHelper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class User extends Authenticatable  implements HasMedia
{
    use HasFactory, Notifiable, HasApiTokens, InteractsWithMedia;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'type',
        'governorate_id',
        'country_id',
        'grade_id',
        'section_id',
        'child_code',
        'password',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_login_time' => 'datetime',
            'last_login_at' => 'datetime',
        ];
    }


    public function registerMediaCollections(): void
    {
        $this->addMediaCollection(StudentPhotoEnum::IMAGE)->singleFile();
    }

    public function image()
    {
        return MediaHelper::mediaRelationship($this, 'image');
    }


    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function governorate()
    {
        return $this->belongsTo(Governorate::class, 'governorate_id');
    }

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

    public function studentHomeworkAnswers()
    {
        return $this->hasMany(StudentHomeworkAnswer::class, 'user_id');
    }

    public function studentTestAnswers()
    {
        return $this->hasMany(StudentTestAnswer::class, 'user_id');
    }

    public function studentChildren()
    {
        return $this->hasMany(User::class, 'child_code', 'child_code')
            ->where('type', AuthTypeEnum::STUDENT)
            ->orderBy('id', 'asc');
    }
}
