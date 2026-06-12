<?php

namespace Modules\Auth\Livewire\Auth;

use Livewire\Component;
use App\Models\User;
use App\Models\Verification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\VerificationEmail;
use App\Mail\WelcomeUserMail;
use Illuminate\Support\Str;
use Modules\Auth\Emails\VerifyUserMail ;
use Modules\Auth\Emails\WelcomeUserMail as EmailsWelcomeUserMail;

class Verify extends Component
{
    public $emailOrPhone, $otp, $phone, $email, $nextRoute;
    public $user, $count = 0;
    public $time_remaining = 0;

    public function mount( $email=null)
    {
        $this->email = $email;

        if ( !$email ) {
            return redirect()->route('notfound');
        }

        $user = User::where('email', $email)->first();

        if (!$user) {
            return redirect()->route('notfound');
        }

        if ($user->email_verified_at) {
            return redirect()->route('home');
        }

        $this->user = $user;
        $this->phone = $user->phone ?? ''; // Ensure it's initialized

        $this->sendOtp($user);


      }

    public function ResendOtp()
    {
        $user = User::where('email', $this->email)->first();

        if (!$user) {
            return redirect()->route('auth::notfound');
        }

        $this->sendOtp($user);
    }

    public function sendOtp($user)
    {
        $this->time_remaining = 60;
        $this->deleteOldRequests();
        $this->checkMyRequests($user);
        $this->dispatch('start_timer');
    }

    public function checkMyRequests($user)
    {
        $recentRequests = Verification::where('email', $user->email)
            ->where('created_at', '>=', now()->subHour())
            ->get();

        $count = $recentRequests->count();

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
            'user_id' => $user->id,
            'code' => rand(1000, 9999),
            'token' => Str::random(60),
            'email' => $user->email,
            'phone' => $user->phone,
            'expire' => time() + (60 * 60), // 1 hour
        ]);

        //dd($verification);

        // Send Email (Optional: send welcome first, then verify)
        Mail::to($user->email)->send(new VerifyUserMail($verification, $user));

        session()->flash('success', 'تم إرسال  رابط التحقق بنجاح، ينتهي صلاحية الرابط خلال ساعة واحدة');
    }

    public function deleteOldRequests()
    {
        Verification::where('created_at', '<=', now()->subHour())->delete();
    }



    public function resetTimer()
    {
        $this->time_remaining = 0;
    }

    public function render()
    {
        return view('auth::livewire.auth.verify')->layout('auth::layouts.app');
    }
}
