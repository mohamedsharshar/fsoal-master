<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use Spatie\Translatable\HasTranslations;

class Seniority extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
    use HasTranslations;
    protected $guarded = [];

    public $casts = [
        'eligibility_rules' => 'array',
        'display_name' => 'array',
    ];

    public function users()
    {
        return $this->hasMany(User::class, 'seniority_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
