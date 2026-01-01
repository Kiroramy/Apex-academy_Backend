<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssistantProfile extends Model
{
    //
    protected $fillable = [
        'user_id',
        'assistant_for_teacher',
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function teacher()
    {
        return $this->belongsTo(TeacherProfile::class, 'assistant_for_teacher');
    }

}
