<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    // التعديل المهم: ربط الموديل بجدول attendance (مش attendances)
    protected $table = 'attendance';

    protected $fillable = [
        'student_id',
        'lecture_id',
        'check_in',
        'check_out',
        'status',
        'confidence',
    ];

    // علاقة الحضور بالطالب
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    // علاقة الحضور بالمحاضرة
    public function lecture()
    {
        return $this->belongsTo(Lecture::class);
    }
}
