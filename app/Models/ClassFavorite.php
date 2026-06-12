<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassFavorite extends Model
{
    protected $guarded = [];

    public function class()
    {
        return $this->belongsTo(TeacherGroup::class, 'class_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
