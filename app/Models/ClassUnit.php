<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassUnit extends Model
{
    protected $guarded = [];

    public function lesson_plans()
    {
        return $this->hasMany(LessonPlan::class, 'class_unit_id');
    }

    public function class()
    {
        return $this->belongsTo(TeacherGroup::class, 'class_id');
    }
}
