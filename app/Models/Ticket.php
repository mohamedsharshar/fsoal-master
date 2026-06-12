<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use Spatie\Translatable\HasTranslations;

class Ticket extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
  use HasTranslations;
  protected $table = 'tickets';
  protected $guarded = [];

 protected $translatable = ['subject', 'message', 'reply'];





}
