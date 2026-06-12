<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use Spatie\Translatable\HasTranslations;

class Curriculum extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
  use HasTranslations;

  protected  $table = 'curriculums';
  protected $guarded = [];
  public $translatable = ['name', 'description'];





    public function subjects()
    {
        return $this->hasMany(Subject::class, 'curriculum_id');
    }

    public function stages()
    {
        return $this->hasMany(Subject::class, 'stage_id');
    }

    public function userDocuments()
    {
        return $this->hasMany(UserDocument::class, 'curriculum_id');
    }


public function stage()
{
    return $this->belongsTo(Stage::class);
}

  protected $casts = [
        'name' => 'array',          // JSON مترجم
        'description' => 'array',    // JSON مترجم
    ];

    const STATUS_ACTIVE = 1;
    const STATUS_INACTIVE = 0;
}
