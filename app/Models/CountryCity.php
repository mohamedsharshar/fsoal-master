<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use OwenIt\Auditing\Contracts\Auditable;

class CountryCity extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
    use SoftDeletes;
    public $table = "countries_cities";

    public $guarded = [];


    public function record_creator()
    {
        return $this->belongsTo(User::class, 'user_added');
    }

    protected static function booted()
    {
        static::creating(function ($record) {
            $record->user_added = Auth::id();
        });
    }
}
