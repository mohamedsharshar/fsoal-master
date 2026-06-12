<?php

namespace Modules\Auth\Livewire\Auth;

use App\Models\User;
use App\Models\Verification;
use Livewire\Component;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Hash;

class PasswordReset extends Component
{
    public $token;
    public $email;

    public $newPass, $confpass;
    public $newPass_confirmation;
    public $linkValid = false;

    public function mount($token = null, $email = null)
    {

        $this->token = $token;
        $this->deleteOldRequests();

        if (!$this->token) {
            session()->flash('error', __('auth.invalid_reset_link'));
            return;
        }

        $this->checkVerifyLink();
    }

    public function checkVerifyLink()
    {
        $verification = Verification::where('token', $this->token)
            ->where('expire', '>', time())
            ->first();

        if (!$verification) {
            session()->flash('error', __('auth.expired_or_invalid_link'));
            $this->linkValid = false;
        } else {
            $this->linkValid = true;
        }
    }

    public function savenewpass()
    {
        $this->validate([
            'newPass' => [
                'required',
                'min:8',
                'confirmed',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@#$%^&*()_+\-=\[\]{}|;:\'",.<>\/?\\!])[A-Za-z\d@#$%^&*()_+\-=\[\]{}|;:\'",.<>\/?\\!]+$/',
            ],
        ], [
            'newPass.required' => __('auth.password.required'),
            'newPass.confirmed' => __('auth.password.confirmed'),
            'newPass.regex' => __('auth.password.regex'),
        ]);

        $verification = Verification::where('token', $this->token)
            //->where('email', $this->email)
            ->where('expire', '>', time())
            ->first();

        if (!$verification) {
            session()->flash('error', __('auth.expired_or_invalid_link'));
            $this->linkValid = false;
            return;
        }

        $this->email = $verification->email;

        $user = User::where('email', $this->email)->first();

        if (!$user) {
            session()->flash('error', __('auth.user_not_found'));
            return;
        }

        $user->password = Hash::make($this->newPass);
        $user->password_reset_token = null;
        $user->email_verified_at = now();
        $user->force_reset_pswrd = false;
        $user->save();

        if($user->register_steps < 8) {
            return $this->redirect("/register/teacher/{$verification->token}");
        }

        $verification->update([
            'expire' => time()
        ]);

        session()->flash('success', __('auth.password_reset_success'));
        
        return redirect()->route('home');
    }

    public function deleteOldRequests()
    {
        $requests_old = Verification::where('expire', '<=', time())->get();
        if ($requests_old->isNotEmpty()) {
            foreach ($requests_old as $request_old) {
                $request_old->delete();
            }
        }
    }



    public function render()
    {
        return view('auth::livewire.auth.password-reset')
            ->layout('auth::layouts.app');
    }
}
