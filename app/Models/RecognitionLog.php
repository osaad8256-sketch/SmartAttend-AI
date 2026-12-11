<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecognitionLog extends Model
{
    use HasFactory;

    public $timestamps = false; // الجدول مش فيه updated_at

    protected $fillable = [
        'lecture_id', 'recognition_status', 'confidence',
    ];

    public function lecture()
    {
        return $this->belongsTo(Lecture::class);
    }
}
