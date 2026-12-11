<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FaceProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id', 'model_version', 'samples_count', 'status', 'enrolled_at',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
