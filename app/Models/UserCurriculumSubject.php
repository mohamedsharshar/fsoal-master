<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class UserCurriculumSubject extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
  protected $table = 'user_curriculum_subjects';
  protected $guarded = [];





  public function curriculum()
  {
    return $this->belongsTo(Curriculum::class, 'curriculum_id');
  }
  public function stage()
  {
    return $this->belongsTo(Stage::class, 'stage_id');
  }

  public function subject()
  {
    return $this->belongsTo(Subject::class, 'subject_id');
  }
   public function lang()
  {
    return $this->belongsTo(CountryCity::class, 'lang_id');
  }

  public function user()
  {
    return $this->belongsTo(User::class, 'user_id');
  }








}
