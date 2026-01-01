<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LessonPurchase extends Model
{
    //
    protected $fillable = [
        'student_id',
        'lesson_id',
        'purchase_date',
    ];
    public function lesson(){
        return $this->belongsTo(Lesson::class);
    }
    public function student(){
        return $this->belongsTo(StudentProfile::class);
    }
}
