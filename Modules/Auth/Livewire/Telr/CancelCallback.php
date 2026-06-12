<?php

namespace Modules\Auth\Livewire\Telr;

use Livewire\Component;

class CancelCallback extends Component
{
    public function render()
    {
        return view('auth::livewire.telr.cancel-callback')
         ->layout('auth::layouts.app');

    }
}
