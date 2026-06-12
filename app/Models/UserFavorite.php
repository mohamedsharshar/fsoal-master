<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserFavorite extends Model
{
    protected $guarded = [];

    public function favoriter()
    {
        return $this->belongsTo(User::class, 'favoriter_id');
    }

    public function favorited()
    {
        return $this->belongsTo(User::class, 'favorited_id');
    }
}
