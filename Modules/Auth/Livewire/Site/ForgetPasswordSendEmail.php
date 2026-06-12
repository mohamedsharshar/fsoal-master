<?php

namespace Modules\Auth\Livewire\Site;

use App\Models\User;
use App\Models\Verification;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Livewire\Component;
use Modules\Auth\Emails\VerifyUserPassword;
use Modules\Auth\Livewire\Auth\Verify;

class ForgetPasswordSendEmail extends Component
{


    public $email;
    public $verification;
    public $guard = 'teacher';

    public function mount()
    {
        // $this->email = auth()->user()->email;
    }
    public function render()
    {
        return view('auth::livewire.site.forget-password-send-email');
    }



    public function sendEmail()
    {
        $this->validate([
            'email' => 'required|email|exists:users,email',
        ]);



        $user = User::where('email', $this->email)->first();
        if (!$user) {
            $this->addError('email', __('This email is not found.'));
            return;
        }
        if ($user->status == 'pending' || $user->register_steps != 8) {
            $this->addError('email', __('Your account is inactive. Please contact support.'));
            return;
        }
        if (! in_array($user->role_id, [3, 4, 5])) {
            $this->addError('email', __('This email is not teacher ,parent or student.'));
            return;
        }


        if ($user->role_id == 3) {
            $this->guard = 'teacher';
        }
        if ($user->role_id == 4) {
            $this->guard = 'parent';
        }
        if ($user->role_id == 5) {
            $this->guard = 'student';
        }

        $verification = Verification::create([
            'type' => $this->guard ?? '',
            'user_id' => $user->id,
            'code' => rand(100000, 999999),
            'token' => Str::random(60),
            'email' => $user->email,
            'phone' => $user->phone,
            'expire' => time() + (60 * 60), // 1 hour expiration 
        ]);

        $this->verification = $verification;

        Cookie::queue('user_id', $user->id, 60);
        Cookie::queue('verification_id', $verification->id, 60);


        // Send the password reset email
        Mail::to($this->email)->send(new VerifyUserPassword($verification));

        session()->flash('message', 'We have emailed you with  your password reset link!');

        // Optionally, you can redirect the user to a different page
        // return redirect()->route('login');
    }
}
