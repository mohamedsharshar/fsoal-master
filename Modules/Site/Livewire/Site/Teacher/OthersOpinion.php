<?php

namespace Modules\Site\Livewire\Site\Teacher;

use App\Models\Stage;
use App\Models\UserCurriculumSubject;
use App\Models\UserRate;
use Livewire\Component;

class OthersOpinion extends Component
{

 public $userrates;

  public function mount(){
        $userrates = UserRate::with('user','teacher')
          ->orderBy('id','desc')->get();

          $this->userrates = $userrates->map(function($row){
             $data = UserCurriculumSubject::where('user_id',$row->user_id)->first();
             if ($data) {
                $row->stage = Stage::find($data->stage_id);
            } else {
                $row->stage = null; 
            }
            return $row;
          });

  }
    public function render()
    {
        return view('site::livewire.site.teacher.others-opinion');
    }
}
