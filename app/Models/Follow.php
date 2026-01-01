<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Follow extends Model
{
    //
    protected $fillable = [
        'student_id',
        'teacher_id',
        
    ];
    public function student()
    {
        return $this->belongsTo(StudentProfile::class);
    }
    public function teacher()
    {
        return $this->belongsTo(TeacherProfile::class);
    }
}
