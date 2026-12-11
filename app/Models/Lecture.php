<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lecture extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id', 'lecture_date', 'start_time', 'end_time', 'status',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function attendance()
    {
        return $this->hasMany(Attendance::class);
    }

    public function recognitionLogs()
    {
        return $this->hasMany(RecognitionLog::class);
    }
}
