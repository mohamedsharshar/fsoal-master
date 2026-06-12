<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use Spatie\Translatable\HasTranslations;

class UserBalance extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
  use HasTranslations;
  protected $table = 'user_balances';
  protected $guarded = [];

  public $translatable = ['notes'];


  public function user()
  {
    return $this->belongsTo(User::class);
  }



}
