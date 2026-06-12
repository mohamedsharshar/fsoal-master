<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionReport extends Model
{
    protected $guarded = [];

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }
}
