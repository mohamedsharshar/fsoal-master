<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationUsersStatuses extends Model
{
    protected $guarded = [];

    public function notification()
    {
        return $this->belongsTo(Notification::class, 'notification_id');
    }

}
