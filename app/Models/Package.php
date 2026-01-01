<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    //
    protected $fillable = [
        'name',
        'description',
        'price',
        'package_img',
        'level_id',
        'teacher_id',
        'subject_id',
    ];
    public function lessons()
    {
        return $this->belongsToMany(Lesson::class);
    }
}
