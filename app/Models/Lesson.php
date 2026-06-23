<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use JoisarJignesh\Bigbluebutton\Facades\Bigbluebutton;
use Illuminate\Support\Str;
use Carbon\Carbon;
use OwenIt\Auditing\Contracts\Auditable;
class Lesson extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
  protected $table = 'lessons';

    protected $guarded = [];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    public function notes($userId = null)
    {
        return $this->hasMany(LessonNote::class)->when($userId, fn($q) => $q->where('user_id', $userId));
    }






/******************************************************* */

    //   public function syncBbbMeeting(): void
    // {
    //     // 1. إنشاء الاجتماع (أو إعادة إنشائه)
    //     $response = Bigbluebutton::create([
    //         'meetingID'      => $this->meeting_id,
    //         'meetingName'    => $this->meeting_name,
    //         'moderatorPW'    => $this->moderator_pw,
    //         'attendeePW'     => $this->attendee_pw,
    //         //'duration'       => $this->duration,
    //         //'record'         => $this->record ? 'true' : 'false',
    //       //  'endCallbackUrl' => route('bbb.callback.end'),
    //     ]);

    //     // 2. توليد روابط الإنضمام
    //     $teacherLink = Bigbluebutton::join([
    //         'meetingID' => $response['meetingID'],
    //         'userName'  => "Teacher{$this->teacher_id}",
    //         'password'  => $this->moderator_pw,
    //         //'redirect'  => false,
    //     ]);
    //     $studentLink = Bigbluebutton::join([
    //         'meetingID' => $response['meetingID'],
    //         'userName'  => "Student{$this->student_id}",
    //         'password'  => $this->attendee_pw,
    //       //  'redirect'  => false,
    //     ]);

    //     // 3. خزن الروابط والحقل meeting_id وحالة البدء
    //     $this->update([
    //         'meeting_id'       => $response['meetingID'],
    //         'student_link'     => $studentLink,
    //         'teacher_link'     => $teacherLink,
    //         'status'           => 'scheduled',
    //         'start_time'       => now(),
    //         'bbb_response_log' => json_encode($response),
    //     ]);
    // }





/******************************************************* */

// app/Models/Lesson.php



// public function updateStatusBasedOnTimeAndBBB()
// {
//     $now = Carbon::now();

//     if ($this->start_time < $now && $this->end_time > $now) {
//         // Between start and end
//         try {
//             $response = Bigbluebutton::isMeetingRunning([
//                 'meetingID' => $this->meeting_id,
//             ]);

//             $isRunning = $response ?? false;
//             $this->status = $isRunning ? 'live' : 'waiting';
//         } catch (\Exception $e) {
//           //  \Log::warning('BBB status check failed: ' . $e->getMessage());
//             $this->status = 'waiting'; // fallback
//         }
//     }

//     if ($this->end_time <= $now) {
//         $this->status = 'ended';
//     }

//     $this->save();
// }


/********************************************* */

// In app/Models/Lesson.php

public function getStatusAttribute($value)
{
   $now = now();

    if (empty($this->meeting_id)) {
        return  'cancelled';
    }

      $bbb  = Bigbluebutton::isMeetingRunning([
                'meetingID' => $this->meeting_id,
            ]);
        $newStatus = $bbb ?'live' :'scheduled';

    if ($this->start_time <= $now && $this->end_time > $now) {
        try {

           $newStatus=  $bbb ? 'live' : 'waiting';
        } catch (\Exception $e) {
            $newStatus ='waiting';
        }
    }

    if ($this->end_time <= $now) {
        $newStatus = $bbb ? 'live': 'completed';
    }

        if ($value !== $newStatus) {
            $this->updateQuietly(['status' => $newStatus]);
        }
    return  $newStatus;
}









protected $casts = [
    'start_time' => 'datetime',
    'end_time' => 'datetime',
    'allow_record' => 'boolean',
    'student_link' => 'json',
    'teacher_link' => 'json',
    'record_url' => 'json',
];



}
