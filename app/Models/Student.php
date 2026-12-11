<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'university_id', 'department', 'level',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function faceProfile()
    {
        return $this->hasOne(FaceProfile::class);
    }

    public function attendance()
    {
        return $this->hasMany(Attendance::class);
    }
}
