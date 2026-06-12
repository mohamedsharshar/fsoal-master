<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ClassTarget extends Model
{
    protected $guarded = [];

    public function class()
    {
        return $this->belongsTo(TeacherGroup::class, 'class_id');
    }
}
