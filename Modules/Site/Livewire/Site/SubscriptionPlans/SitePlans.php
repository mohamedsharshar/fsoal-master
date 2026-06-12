<?php

namespace Modules\Site\Livewire\Site\SubscriptionPlans;

use App\Models\SubscriptionPlan;
use Livewire\Component;

class SitePlans extends Component
{

  public function mount(){
    $subscription = SubscriptionPlan::where('status',1)
    ->where('deleted_at',null)->get();
       $this->subscription = collect($subscription);
  }



  public $subscription;
  public function updated($name, $value)
  {
    // dd($name, $value);
  }
    public function render()
    {
        return view('site::livewire.site.subscription-plans.site-plans')
           ->layout('site::livewire.site.layouts.app');
    }
}
