<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class LessonNote extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
      protected $fillable = [
        'lesson_id', 'user_id','note'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function lesson()
    {
        return $this->belongsTo(Lesson::class, 'session_id');
    }
}
