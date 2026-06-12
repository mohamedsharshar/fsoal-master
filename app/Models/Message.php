<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $guarded = [];

    public const STATUS_SENT = 'sent';
    public const STATUS_READ = 'seen';

    public function chat()
    {
        return $this->belongsTo(Chat::class);
    }

    public function sender()
    {
        return $this->belongsTo(User::class);
    }

    public function userStatuses()
    {
        return $this->hasMany(MessageUserStatus::class);
    }
}
