<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class TeacherAvailability extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;

    protected $table = 'teacher_availabilities';
    protected $guarded = [];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'date' => 'date',
    ];

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function weeklySchedules()
    {
        return $this->hasMany(WeeklySchedule::class, 'teacher_availability_id');
    }
}
