<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class DailySlot extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
    protected $table = 'daily_slots';
    protected $guarded = [];

    public function weeklySchedule()
    {
        return $this->belongsTo(WeeklySchedule::class, 'weekly_schedule_id');
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function teacherAvailability()
    {
        return $this->belongsTo(TeacherAvailability::class, 'teacher_availability_id');
    }


    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }


}
