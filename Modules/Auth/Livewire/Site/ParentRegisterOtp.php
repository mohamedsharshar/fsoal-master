<?php

namespace Modules\Auth\Livewire\Site;

use App\Models\Referrals;
use App\Models\User;
use App\Models\Verification;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Livewire\Component;
use Modules\Auth\Emails\UserCompleateRegisterMail;
use Modules\Auth\Emails\VerifyUserMail;

class ParentRegisterOtp extends Component
{
    public $verification, $verification_id, $user, $user_id, $time_remaining = 60, $otp, $count = 3;
    public $guard = 'parent';

    public $code, $routeName;
    protected $listeners = ['sendOtpParent' => 'sendOtpParent'];

    public function mount()
    {

        /**********************referral link********************* */
        $routeName = Route::currentRouteName();
        Cookie::queue(Cookie::forget('referral_code'));

        if ($routeName == 'referral_link') {
            $code = Cookie::get('referral_code');
            if ($code) {
                $this->code = $code;
            }
        } else {
            $this->code = null;
        }

        /************************************************************ */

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
        return view('auth::livewire.site.parent-register-otp');
    }

    public function sendOtpParent()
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

        Mail::to($user->email)->send(new VerifyUserMail($verification, $user));
        // dd($this->count , $this->time_remaining);
        $this->dispatch('start_timer_p', time: $this->time_remaining, count: $this->count);
    }

    public function deleteOldRequests()
    {
        Verification::where('created_at', '<=', now()->subHour())->delete();
    }

    public function resetTimer_p()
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

        $user->email_verified_at = now();
        $user->status = 'active';
        $user->register_steps = 8;
        $user->save();

        /**************************if referral link***************************** */
        if ($this->code) {
            $linkowner = User::where(['referral_code' => $this->code, 'status' => 'active', 'deleted_at' => null])->first();
            if ($linkowner) {
                Referrals::create([
                    'referrer_id'      => $linkowner->id,
                    'referred_user_id' => $user->id, // or $this->user_id
                    'referral_code'    => $this->code,
                    'source'           => 'web',
                    'status'           => 'pending',
                    'ip_address'       => Request::ip(),
                    'user_agent'       => Request::header('User-Agent'),
                ]);
            }

            Cookie::queue(Cookie::forget('referral_code'));
        }
        /***************************************************** */





        Mail::to($user->email)->send(new UserCompleateRegisterMail($user));
        // ///////////////////////////////////add login//////////////////////////


        auth()->guard('web')->login($user);
        ///////////////////////////////////////////////////////////////////////
        return redirect()->route('home');
    }
}
