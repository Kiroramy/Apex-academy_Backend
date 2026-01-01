<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackagePurchase extends Model
{
    //
    protected $fillable = [
        'student_id',
        'package_id',
        'purchase_date',
    ];
    public function package(){
        return $this->belongsTo(Package::class);
    }
    public function student(){
        return $this->belongsTo(StudentProfile::class);
    }
}
