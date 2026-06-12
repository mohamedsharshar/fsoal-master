<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class Category extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
    const STATUS_INACTIVE = 0;
    const STATUS_ACTIVE = 1;

    public static function statuses()
    {
        return [
            self::STATUS_ACTIVE => __('ms_lang.Active'),
            self::STATUS_INACTIVE => __('ms_lang.Inactive'),
        ];
    }

    protected $guarded = [];


}
