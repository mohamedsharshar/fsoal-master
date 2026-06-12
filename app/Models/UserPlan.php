<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class UserPlan extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
  protected $table = 'user_plans';
  protected $guarded = [];




  public function user()
  {
    return $this->belongsTo(User::class, 'user_id');
  }

  public function subscription()
  {
        return $this->belongsTo(SubscriptionPlan::class, 'plan_id');
  }






}
