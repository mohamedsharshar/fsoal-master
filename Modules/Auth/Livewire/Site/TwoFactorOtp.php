<?php

namespace Modules\Auth\Livewire\Site;

use App\Models\User;
use App\Models\Verification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Livewire\Component;
use Modules\Auth\Emails\TwoFactorAuthMail;
use Modules\Auth\Emails\UserCompleateRegisterMail;
use Modules\Auth\Emails\VerifyUserMail;

class TwoFactorOtp extends Component
{
    public $verification, $verification_id, $user, $user_id, $time_remaining = 60, $otp, $count = 3;
  
     protected $listeners = ['sendOtptwofactor' => 'sendOtptwofactor'];

    public function mount()
    {
        // $user_id = Cookie::get('user_id');
        // if ($user_id) {
        //     $this->user_id = $user_id;
        //     $this->user = User::find($user_id);
        //     $this->sendOtp();
        // } else {
        //     return redirect()->route('not_found');
        // }
    }

    public function render()
    {
        return view('auth::livewire.site.two-factor-otp');
    }

    public function sendOtptwofactor()
    {
        $this->sendOtp();
    }

    public function sendOtp()
    {

        $user_id = Cookie::get('user_id');
        if ($user_id) {
            $this->user_id = $user_id;
            $user = User::find($user_id);
            $this->user = $user;
            $this->time_remaining = 60;
            $this->deleteOldRequests();
            $this->checkMyRequests($user);
        } else {
            return redirect()->route('not_found');
        }
    }

    public function checkMyRequests($user)
    {
        $recentRequests = Verification::where('email', $user->email)
            ->where('created_at', '>=', now()->subHour())
            ->get();

        $count = $recentRequests->count() ?? 0;

        if ($count > 2) {
            $this->count = 0;
            session()->flash('error', 'لقد تم تجاوز حد الطلبات في الساعة الماضية');
            return;
        } else {
            $this->count = 2 - $count;
        }

        $this->saveCodeAndSendEmailOrSms($user);
    }

    public function saveCodeAndSendEmailOrSms($user)
    {
        $verification = Verification::create([
            'type' => $this->guard ?? 'parent',
            'user_id' => $user->id,
            'code' => rand(100000, 999999),
            'token' => Str::random(60),
            'email' => $user->email,
            'phone' => $user->phone,
            'expire' => time() + (60 * 60),
        ]);

        $this->verification = $verification;

        Cookie::queue('user_id', $user->id, 60);
        Cookie::queue('verification_id', $verification->id, 60);

        Mail::to($user->email)->send(new TwoFactorAuthMail($user,$verification));
// dd($this->count , $this->time_remaining);
       $this->dispatch('start_timer_twofactor', time: $this->time_remaining , count: $this->count);
    }

    public function deleteOldRequests()
    {
        Verification::where('created_at', '<=', now()->subHour())->delete();
    }

    public function resetTimer_twofactor()
    {
        $this->time_remaining = 0;
    }

    public function ResendOtp()
    {
        if (!$this->user) {
            return redirect()->route('not_found');
        }
        $this->sendOtp();
    }





    public function verifyOtp()
    {
      $this->validate([
      'otp' => 'required|numeric|digits:6',
      ], [
          'otp.required' => __('auth.otp.required'),
          'otp.numeric'  => __('auth.otp.numeric'),
          'otp.digits'   => __('auth.otp.digits'),
      ]);


        $verification_id = Cookie::get('verification_id');
        $verification = Verification::find($verification_id);
        $verification = Verification::where('token', $verification?->token)
            ->where('code', $this->otp)
            ->where('created_at', '>=', now()->subHour())
            ->first();

        if (!$verification) {
            // $this->addError('otp', __('كود التفعيل غير صحيح'));
            $this->addError('otp', __('auth.invalid_otp'));
            return;
        }

        $user = User::where(['id' => $verification->user_id, 'deleted_at' => null])->first();
        if (!$user) {
            return redirect()->route('not_found');
        }

////////////////////////login twofactor///////////////////////////
         Auth::guard('web')->login($user);
          session()->regenerate();
///////////////////////////////////////////////////////////////////////
        return redirect()->route('home');
    }
}