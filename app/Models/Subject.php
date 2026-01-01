<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    //
    protected $fillable = [
        'name',
        'description',
        'subject_img'
    ];
    protected $appends = ['subject_img_url'];

public function getSubjectImgUrlAttribute()
{
    return $this->subject_img
        ? asset('storage/' . $this->subject_img)
        : asset('images/default.png'); // إن أردت صورة افتراضية
}

    public function lessons()
    {
        return $this->hasMany(Lesson::class);
    }
    public function teachers()
    {
        return $this->hasMany(TeacherProfile::class);
    }
}
