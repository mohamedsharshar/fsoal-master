<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Referrals extends Model
{
    protected $table = 'referrals';
    protected $guarded = [];

    public const STATUS_GRANTED = 1;
    public const STATUS_USED = 2;
    public const STATUS_EXPIRED = 3;




    //-------------------------------------------------

    public function referrer()
    {
        return $this->belongsTo(User::class, 'referrer_id');
    }

    public function referred()
    {
        return $this->belongsTo(User::class, 'referred_user_id');
    }
}
