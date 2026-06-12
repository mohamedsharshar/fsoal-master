<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use Spatie\Translatable\HasTranslations;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\HasMedia;

class PlatformPost extends Model  implements HasMedia, Auditable
{
    use \OwenIt\Auditing\Auditable;
    
    use InteractsWithMedia;

    use HasTranslations;

    const STATUS_DRAFT = 1;
    const STATUS_SCHEDULED = 2;
    const STATUS_PUBLISHED = 3;

    public static function statuses()
    {
        return [
            self::STATUS_DRAFT => __('ms_lang.Draft'),
            self::STATUS_SCHEDULED => __('ms_lang.Scheduled'),
            self::STATUS_PUBLISHED => __('ms_lang.Published'),
        ];
    }

    protected $fillable = [
        'title',
        'content',
        'cover_image',
        'category_id',
        'status',
        'scheduled_at',
        'published_at',
        'author',
    ];

    public $translatable = ['title', 'content'];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}
