<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use Spatie\Translatable\HasTranslations;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\HasMedia;

class Testimonial extends Model  implements HasMedia, Auditable
{
    use \OwenIt\Auditing\Auditable;
    use InteractsWithMedia;
    use HasTranslations;
    protected $table = 'testimonials';
    protected $guarded = [];
    public $translatable = ['name', 'description', 'position'];
}
