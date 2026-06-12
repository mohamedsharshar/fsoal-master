<?php

namespace Modules\Site\Livewire\Site\Payments;

use App\Models\SubscriptionPlan;
use Livewire\Component;

class Plan extends Component
{

    public $id;

    public function render()
    {
        return view('site::livewire.site.payments.plan', [
            'plan' => SubscriptionPlan::findOrFail($this->id),
        ]);
    }
}
