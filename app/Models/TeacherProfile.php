<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeacherProfile extends Model
{
    //
    protected $fillable = [
        'user_id',
        'subject_specialization',
        'years_of_experience',
        'bio',
        'profile_picture',
        'phone',
        'subject_id',

    ];
    protected $appends = ['profile_picture_url'];

public function getProfilePictureUrlAttribute()
{
    return $this->profile_picture
        ? asset('storage/' . $this->profile_picture)
        : asset('images/default.png'); // إن أردت صورة افتراضية
}


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function follow()
    {
        return $this->hasMany(Follow::class);
    }
    public function assistant()
    {
        return $this->hasMany(AssistantProfile::class);
    }
    public function code()
    {
        return $this->hasMany(Code::class);
    }
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
    public function lessons()
    {
        return $this->hasMany(Lesson::class);
    }
    public function packages()
    {
        return $this->hasMany(Package::class);
    }


}
