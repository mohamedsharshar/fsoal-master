<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class AiReport extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
    protected $table = 'ai_reports';
    protected $guarded = [];
    protected $casts = [
        'flagged_items' => 'array',
    ];
    public function content()
    {
        return $this->hasOne(Content::class, 'id', 'content_id');
    }
}
