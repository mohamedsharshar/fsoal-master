<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class WeeklySchedule extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
    protected $table = 'weekly_schedules';
    protected $guarded = [];

    public function teacherAvailability()
    {
        return $this->belongsTo(TeacherAvailability::class, 'teacher_availability_id');
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }


    public function dailySlots()
    {
        return $this->hasMany(DailySlot::class, 'weekly_schedule_id');
    }
}
