<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use RalphJSmit\Helpers\Laravel\Concerns\HasFactory;

class Enrollment extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    protected $casts = [
        'joined_at' => 'datetime',
    ];

    public function teacherGroup()
    {
        return $this->belongsTo(TeacherGroup::class, 'group_id');
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
