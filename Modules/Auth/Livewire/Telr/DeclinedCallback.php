<?php

namespace Modules\Auth\Livewire\Telr;

use Livewire\Component;

class DeclinedCallback extends Component
{
    public function render()
    {
        return view('auth::livewire.telr.declined-callback')
        ->layout('auth::layouts.app');
    }
}
