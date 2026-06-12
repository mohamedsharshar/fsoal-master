<?php

// app/Models/Content.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Contracts\Auditable;

class Content extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
    use SoftDeletes;

    const TYPE_QUIZ = 1;
    const TYPE_POST = 2;

    const STATUS_PENDING = 1;
    const STATUS_UNDER_REVIEW = 2;
    const STATUS_APPROVED = 3;
    const STATUS_REJECTED = 4;
    protected  $guarded =[];



    protected $casts = [
        'content_data' => 'array',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function aiReports()
    {
        return $this->hasMany(AiReport::class, 'content_id');
    }

    public function getTypeNameAttribute()
    {
        $types = [
            self::TYPE_QUIZ => __('ms_lang.Quiz'),
            self::TYPE_POST => __('ms_lang.Post'),
        ];

        return $types[$this->type] ?? __('ms_lang.Unknown');
    }

    // دالة للحصول على وصف الحالة
    public function getStatusNameAttribute()
    {
        $statuses = [
            self::STATUS_PENDING => __('ms_lang.Pending'),
            self::STATUS_UNDER_REVIEW => __('ms_lang.Under_Review'),
            self::STATUS_APPROVED => __('ms_lang.Approved'),
            self::STATUS_REJECTED => __('ms_lang.Rejected'),
        ];

        return $statuses[$this->status] ?? __('ms_lang.Unknown');
    }
}
