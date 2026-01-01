<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Level extends Model
{
    //
    protected $fillable = [
        'name',
    ];
    public function lessons()
    {
        return $this->hasMany(Lesson::class);
    }
    public function packages()
    {
        return $this->belongsToMany(Package::class);
    }

    public function students()
    {
        return $this->hasMany(StudentProfile::class);
    }

}
