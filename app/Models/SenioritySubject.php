<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable;
use OwenIt\Auditing\Contracts\Auditable as ContractsAuditable;

class SenioritySubject extends Model implements ContractsAuditable
{
    use Auditable;
    protected $guarded = [];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function seniority()
    {
        return $this->belongsTo(Seniority::class);
    }
}
