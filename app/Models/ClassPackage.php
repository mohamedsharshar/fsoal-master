<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable;

class ClassPackage extends Model
{
    use Auditable;
    // protected $table = 'class_packages';
    protected $guarded = [];

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    public function grade()
    {
        return $this->belongsTo(Stage::class, 'grade_level_id');
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'user_added');
    }

    public function units()
    {
        return $this->hasMany(ClassPackageUnit::class, 'package_id');
    }

    public function classes()
    {
        return $this->hasMany(TeacherGroup::class, 'class_package_id');
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class, 'group_id');
    }
}
