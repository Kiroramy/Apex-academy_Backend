<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str; // ← مهم جدًا
use Illuminate\Support\Facades\Storage;


class StudentProfile extends Model
{
    protected $fillable = [
        'user_id',
        'wallet_balance',
        'profile_picture',
        'date_of_birth',
        'gender',
        'address',
        'city',
        'phone',
        'parent_phone',
        'level_id',
        'slug', // ← أضف هذا إذا لم يكن موجودًا
    ];
    protected $appends = ['profile_picture_url'];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($profile) {
            do {
                $slug = Str::upper(Str::random(4)); // مثل "A7B2"
            } while (StudentProfile::where('slug', $slug)->exists());

            $profile->slug = $slug;
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function parent()
    {
        return $this->hasOne(ParentProfile::class);
    }

    public function follow()
    {
        return $this->hasMany(Follow::class);
    }

    public function level()
    {
        return $this->belongsTo(Level::class);
    }

public function getProfilePictureUrlAttribute()
{
    return $this->profile_picture
        ? asset('storage/' . $this->profile_picture)
        : asset('images/default.png'); // إن أردت صورة افتراضية
}


}
