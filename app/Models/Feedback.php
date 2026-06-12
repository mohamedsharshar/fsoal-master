<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class Feedback extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
    protected $table = 'feedback';
    protected $guarded = [];


    public function fromUser()
    {
        return $this->belongsTo(User::class, 'from_user_id');
    }

    public function toUser()
    {
        return $this->belongsTo(User::class, 'to_user_id');
    }


    public function lesson()
    {
        return $this->belongsTo(Lesson::class, 'session_id');
    }
}
