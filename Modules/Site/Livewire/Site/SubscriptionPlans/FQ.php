<?php

namespace Modules\Site\Livewire\Site\SubscriptionPlans;

use App\Models\Faq;
use Livewire\Component;

class FQ extends Component
{
   public $faqs=[];

     public function mount(){
       $faq = Faq::where('status',1)
        ->where('type','faqs')
        ->orderBy('ord','desc')->get();
       if(count($faq) > 0){
        $this->faqs = $faq;
       }else{
        $this->faqs = [];
       }
     }
    // public $faq;

    public function render()
    {
        return view('site::livewire.site.subscription-plans.f-q');
    }
}
