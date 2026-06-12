<?php

namespace Modules\Site\Livewire\Site\SubscriptionPlans;

use App\Models\Statistic;
use Livewire\Component;

class StatisticView extends Component
{


    public $statistics;
    public function mount()
    {
        $this->statistics = Statistic::where('status', true)->get();

      //  dd($this->statistics);
    }         
    public function render()
    {
        return view('site::livewire.site.subscription-plans.statistic-view');
    }
}
