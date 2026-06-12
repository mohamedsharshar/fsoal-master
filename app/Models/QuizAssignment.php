<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizAssignment extends Model
{
    protected $guarded = [];

    public const STATUS_PENDING = 1;
    public const STATUS_TAKEN = 2;
    public const STATUS_CANCELED = 3;
    public const STATUS_OUT_DATED = 4;

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

}
