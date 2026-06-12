<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use Spatie\Translatable\HasTranslations;

class Stage extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
    use HasTranslations;

    //protected $table = 'stages';
    protected $guarded = [];
    public $translatable = ['name', 'description'];

    protected $casts = [
        'name' => 'array',          // Translatable JSON
        'description' => 'array',    // Translatable JSON
    ];

    const STATUS_ACTIVE = 1;
    const STATUS_INACTIVE = 0;
}
