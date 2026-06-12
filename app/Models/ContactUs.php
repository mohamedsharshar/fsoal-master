<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactUs extends Model
{
    protected $guarded = [];

    public static function booted()
    {
        static::creating(function ($record) {
            $record->user_ip = request()->ip();
        });
    }
}
