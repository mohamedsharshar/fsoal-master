<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use Spatie\Translatable\HasTranslations;

class UserRate extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
    use HasTranslations;
    protected $table = 'user_rates';
    protected $guarded = [];

    public $translatable = ['comment'];




    public function givenRates()
    {
        return $this->hasMany(UserRate::class, 'user_id');
    }

    public function receivedRates()
    {
        return $this->hasMany(UserRate::class, 'tutor_id');
    }


    public function getAverageRatingAttribute()
    {
        return round($this->receivedRates()->avg('rate'), 0, 2);
    }



    public function getRatesCountAttribute()
    {
        return $this->receivedRates()->count();
    }

    public function getUniqueRatersCountAttribute()
    {
        return $this->receivedRates()->distinct('user_id')->count('user_id');
    }





    public function curriculumSubjects()
    {
        return $this->hasMany(UserCurriculumSubject::class, 'user_id');
    }


    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }










    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }



    public function teacher()
    {
        return $this->belongsTo(User::class, 'tutor_id');
    }
}
