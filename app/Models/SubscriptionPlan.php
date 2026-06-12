<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use Spatie\Translatable\HasTranslations;

class SubscriptionPlan extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
    use HasTranslations;

    protected $table = 'subscription_plans';
    protected $guarded = [];

    public const STATUS_ACTIVE = 1;
    public const STATUS_INACTIVE = 0;

    public $translatable = ['name', 'features','sitefeatures'];


    public function plans()
    {
        return $this->hasMany(UserPlan::class, 'plan_id');
    }





}
