<?php

namespace Modules\Auth\Livewire\Social;

use Livewire\Component;

class SocialBtns extends Component
{


public $googleAuthUserStatus;
    public function mount($googleAuthUserStatus = null){
        $this->googleAuthUserStatus = $googleAuthUserStatus;
    }
    public function render()
    {


        //dd($this->googleAuthUserStatus);
        //dd($this->googleAuthUserStatus);

        return view('auth::livewire.social.social-btns');
    }
}
