<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{

    public const STATUS_UNREAD = 'recieved';
    public const STATUS_READ = 'viewed';

    protected $guarded = [];

    public function status()
    {
        return $this->hasMany(NotificationUsersStatuses::class, 'notification_id');
    }
}
