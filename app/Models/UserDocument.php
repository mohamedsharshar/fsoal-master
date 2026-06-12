<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use Spatie\Translatable\HasTranslations;

class UserDocument extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;


    use HasTranslations;
    protected $table = 'user_documents';
     protected $guarded = [];

    // public $translatable = ['name','description','notes'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function subjects()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }
    public function curriculums()
    {
        return $this->belongsTo(Curriculum::class, 'curriculum_id');
    }



    protected $casts = [
        'name' => 'array',          // JSON مترجم
        'description' => 'array',   // JSON مترجم
        'notes' => 'array',
               // JSON مترجم
    ];

     public function setStartDateAttribute($value)
    {
        $this->attributes['start_date'] = $value ? $value . '-01-01' : null;
    }

    public function setEndDateAttribute($value)
    {
        $this->attributes['end_date'] = $value ? $value . '-01-01' : null;
    }

    // تحويل التاريخ إلى سنة عند الاسترجاع
    public function getStartDateAttribute($value)
    {
        return $value ? date('Y', strtotime($value)) : null;
    }

    public function getEndDateAttribute($value)
    {
        return $value ? date('Y', strtotime($value)) : null;
    }



}
