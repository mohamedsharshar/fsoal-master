<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use Spatie\Translatable\HasTranslations;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Subject extends Model implements HasMedia, Auditable
{
    use \OwenIt\Auditing\Auditable;
    use HasTranslations;
    use InteractsWithMedia;
    protected $table = 'subjects';
    protected $guarded = [];
    const STATUS_ACTIVE = 1;
    const STATUS_INACTIVE = 0;

    public $translatable = ['name', 'description'];
    //




    public function curriculum()
    {
        return $this->belongsTo(Curriculum::class, 'curriculum_id');
    }

    public function seniority_subjects()
    {
        return $this->hasMany(SenioritySubject::class, 'subject_id');
    }

    public function teacher_prices()
    {
        return $this->hasMany(TeacherSubjectPrice::class, 'subject_id');
    }

    public function priced_seniorities()
    {
        return $this->belongsToMany(Seniority::class, 'seniority_subjects', 'subject_id', 'seniority_id')
                    ->withPivot('price')
                    ->wherePivotNotNull('price');
    }


    protected $casts = [
        'name' => 'array',
        'description' => 'array',
    ];


    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('subject_image')
            ->singleFile();
    }
}
