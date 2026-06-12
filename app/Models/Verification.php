<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class Verification extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
    use HasFactory;

protected $table = 'verifications';

public $timestamps = true;

protected $guarded = [];

protected $casts = [
    'expire' => 'integer',
];


public function user()
{
    return $this->belongsTo(User::class);
}




}
