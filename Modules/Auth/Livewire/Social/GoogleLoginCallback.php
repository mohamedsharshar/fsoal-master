<?php

namespace Modules\Auth\Livewire\Social;

use App\Models\User;
use Laravel\Socialite\Facades\Socialite;
use Livewire\Component;

class GoogleLoginCallback extends Component
{


    public $UserComeFrom;
    public $UserData, $email, $name, $avatar, $google_id, $inputstatus;



    public function mount()
    {

        try {
            $googleUser = Socialite::driver('google')->stateless()->user();

            $UserComeFrom = $this->getGoogleAuthUserStatus();
            if (!$UserComeFrom) {
                redirect()->route('not_found');
                return;
            }
            $this->UserComeFrom = $UserComeFrom;
        } catch (\Exception $e) {
            //abort(404);
            redirect()->route('not_found');
            return;
        }

        $this->UserData = [
            'id' => $googleUser->getId(),
            'name' => $googleUser->getName(),
            'email' => $googleUser->getEmail(),
            'avatar' => $googleUser->getAvatar(),
        ];

        if (!$this->UserData || $this->UserData['email'] == null) {
            return redirect()->route('not_found');
        }

        $this->email = $this->UserData['email'] ?? null;
        $this->name = $this->UserData['name'] ?? null;
        $this->avatar = $this->UserData['avatar'] ?? null;
        $this->google_id = $this->UserData['id'] ?? null;

        $this->inputstatus = 'disabled';

        /****************** if login*********** */
        $this->checkUserGoogle();
        /*************************************** */
    }

    public function render()
    {
        return view('auth::livewire.social.google-login-callback')
            ->layout('auth::layouts.app');
    }



    public function checkUserGoogle()
    {
        $user = User::where('email', $this->email)->first();

        if ($user && $user->status === 'active') {
            auth()->guard('web')->login($user);
            // if ($user->role_id === 1) {
            //     auth()->guard('web')->login($user);
            // } elseif ($user->role_id === 2) {
            //     auth()->guard('web')->login($user);
            // } elseif ($user->role_id === 3) {
            //     auth()->guard('web')->login($user);
            // } elseif ($user->role_id === 4) {
            //     auth()->guard('web')->login($user);
            // } elseif ($user->role_id === 5) {
            //     auth()->guard('web')->login($user);
            // }
            return redirect()->route('home');
        }


        //show register page



    }




    public function getGoogleAuthUserStatus()
    {
        if (request()->hasCookie('googleAuthUserStatus')) {
            $googleAuthUserStatus = request()->cookie('googleAuthUserStatus');
            return $googleAuthUserStatus;
        } else {
            return false;
        }
    }
}
