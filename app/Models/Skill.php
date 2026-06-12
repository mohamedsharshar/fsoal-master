<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Contracts\Auditable;

class Skill extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
    use SoftDeletes;

    protected $guarded = [];

    protected $casts = [
        'skills' => 'array',
    ];

    public function teachers()
    {
        return $this->belongsToMany(User::class, 'teacher_skill', 'skill_id', 'user_id');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_skill', 'skill_id', 'user_id');
    }

    public function parent() 
    {
        return $this->belongsTo(Skill::class, 'parent_id');
    }

}
