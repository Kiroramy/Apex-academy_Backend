<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Code extends Model
{
    //
    protected $fillable = ['code_text','price','is_redeemed','teacher_id'];

    public function teacher()
    {
        return $this->belongsTo(TeacherProfile::class);
    }
    
}

