<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use Spatie\Translatable\HasTranslations;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\HasMedia;

class Banner extends Model implements HasMedia, Auditable
{
    use \OwenIt\Auditing\Auditable;
    use InteractsWithMedia;
    use HasTranslations;

    protected  $table = 'banners';
    protected $guarded = [];
    public $translatable = ['title', 'description','btn_title'];


    public function registerMediaCollections(): void
    {
        $this
            ->addMediaCollection('banner')
            ->useDisk('public')
            ->singleFile();

        $this
            ->addMediaCollection('banner_shape')
            ->useDisk('public');
    }
}
