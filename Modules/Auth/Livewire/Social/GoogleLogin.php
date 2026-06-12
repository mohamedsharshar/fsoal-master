<?php

namespace Modules\Auth\Livewire\Social;

use Laravel\Socialite\Facades\Socialite;
use Livewire\Component;

class GoogleLogin extends Component
{

    public $googleAuthUserStatus = '';

    public function mount()
    {

        $this->googleAuthUserStatus = request()->get('googleAuthUserStatus', '');
        cookie()->queue(cookie()->forget('googleAuthUserStatus'));
        if($this->googleAuthUserStatus){
         cookie()->queue('googleAuthUserStatus', $this->googleAuthUserStatus, 5 );
        }


        // return redirect()->to(Socialite::driver('google')
        //   ->stateless()->redirect()->getTargetUrl());

        $url = Socialite::driver('google')->stateless()->redirect()->getTargetUrl();
        return redirect($url);
    }




    public function render()
    {
        return view('auth::livewire.social.google-login');
    }
}
