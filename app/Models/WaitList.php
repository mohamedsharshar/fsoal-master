<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Contracts\Auditable;
use RalphJSmit\Helpers\Laravel\Concerns\HasFactory;

class WaitList extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
    use HasFactory, SoftDeletes;

    protected $table = 'wait_lists';

    protected $guarded = [];

    protected $casts = [
        'joined_at' => 'datetime',
        'expires_at' => 'datetime',
        'notified_at' => 'datetime',
    ];

    public function teacherGroup()
    {
        return $this->belongsTo(TeacherGroup::class, 'group_id');
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function enrollment()
    {
        return $this->hasOne(Enrollment::class, 'waitlist_id');
    }

}
