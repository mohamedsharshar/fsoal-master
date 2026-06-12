<?php

namespace App\Models;
use OwenIt\Auditing\Contracts\Auditable;
use Spatie\MediaLibrary\HasMedia;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Spatie\MediaLibrary\InteractsWithMedia;
class ArtMins extends Model implements HasMedia, Auditable
{
    use \OwenIt\Auditing\Auditable;
    use InteractsWithMedia;
    use HasTranslations;

    protected  $table = 'pages';
    protected $guarded = [];
    public $translatable = ['title', 'description'];

    const HOWITWORKS = 1;
    const SERVICES = 2;
    const PRIVACY = 3;
    const TERMS = 4;

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('how_it_works_image')
            ->singleFile();
    }
}
