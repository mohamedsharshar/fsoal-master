<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use Spatie\Translatable\HasTranslations;

class UserDetail extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
   use HasTranslations;
  protected $table= 'user_details';
  protected $guarded =[];

  protected $translatable = ['bio','notes'];



 public function user(){
   return $this->belongsTo(User::class);
 }







 protected $casts = [
        'is_open_notifications' => 'boolean',

    ];




}
