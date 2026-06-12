<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeniorityLog extends Model
{
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function old_seniority()
    {
        return $this->belongsTo(Seniority::class, 'old_seniority_id');
    }

    public function new_seniority()
    {
        return $this->belongsTo(Seniority::class, 'new_seniority_id');
    }
}
