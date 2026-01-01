<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParentProfile extends Model
{
    //
    protected $fillable = [
        'user_id',
        'phone',
        'student_id',

    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function student()
    {
        return $this->belongsTo(StudentProfile::class);
    }


}
