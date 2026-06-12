<?php

namespace Modules\Site\Livewire\Site\SubscriptionPlans;

use App\Models\Stage;
use App\Models\UserCurriculumSubject;
use App\Models\UserRate;
use Livewire\Component;

class OthersAchievment extends Component
{


public $userrates = [];

    public function mount(){


          $userrates = UserRate::with('user','teacher')
          ->orderBy('id','desc')->get();

          $this->userrates = $userrates->map(function($row){
             $data = UserCurriculumSubject::where('user_id',$row->user_id)->first();
             if($data?->stage_id){
             $row->stage = Stage::find($data->stage_id);
             }else{
                $row->stage = null;
             }
            return $row;
          });

        //  $u = $this->userrates[0]->stage;

      //dd($u->name);





                                         //dd($rate->curriculumSubjects);
    }

    public function render()
    {
        return view('site::livewire.site.subscription-plans.others-achievment');
    }
}
