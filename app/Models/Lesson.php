<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    //
    protected $fillable = [
        'teacher_id',
        'lesson_img',
        'title',
        'description',
        'price',
        'duration',
        'level_id',
        'subject_id',
        'lesson_url',
        'exam_form_id',
        'homework_form_id',
    ];
     protected $appends = ['lesson_img_url'];

public function getLessonImgUrlAttribute()
{
    return $this->lesson_img
        ? asset('storage/' . $this->lesson_img)
        : asset('images/default.png'); // إن أردت صورة افتراضية
}

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
    public function teacher()
    {
        return $this->belongsTo(TeacherProfile::class);
    }
    public function packages()
    {
        return $this->belongsToMany(Package::class);
    }
    public function level()
    {
        return $this->belongsTo(Level::class);
    }


}
