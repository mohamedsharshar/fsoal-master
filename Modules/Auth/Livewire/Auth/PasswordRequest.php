<?php

namespace Modules\Auth\Livewire\Auth;

use Illuminate\Support\Str;
use Livewire\Component;
use App\Models\User;
use App\Models\Verification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Modules\Auth\Emails\VerifyUserPassword;

class PasswordRequest extends Component
{
    public $emailOrPhone;
    public $count = 0;

    public function send()
    {
        $this->validate([
            'emailOrPhone' => 'required|string',
        ]);

        $user = User::where('email', $this->emailOrPhone)
                    ->orWhere('phone', $this->emailOrPhone)
                    ->first();

        if (!$user) {
            throw ValidationException::withMessages([
                'emailOrPhone' => __('auth.user_not_found'),
            ]);
        }

        if (empty($user->email)) {
             throw ValidationException::withMessages([
                'emailOrPhone' => __('auth.no_email_for_reset'),
            ]);
        }

        $this->checkMyRequests($user);
    }

    public function checkMyRequests($user)
    {
        $recentRequests = Verification::where('email', $user->email)
            ->where('created_at', '>=', now()->subHour())
            ->get();

        $count = $recentRequests->count();

        if ($count >= 3) {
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
        $code = rand(1000, 9999);
        $token = Str::random(60);
        $expire = time() + (60 * 60);

        $verification = Verification::create([
            'user_id' => $user->id,
            'code' => $code,
            'token' => $token,
            'email' => $user->email,
            'phone' => $user->phone,
            'expire' => $expire,
        ]);

        Mail::to($user->email)->send(new VerifyUserPassword($verification));

        session()->flash('success', 'تم إرسال رابط التحقق بنجاح، ينتهي صلاحية الرابط خلال ساعة واحدة');

        //$this->dispatch('show-success-modal');
    }

    public function render()
    {
        return view('auth::livewire.auth.password-request')->layout('auth::layouts.app');
    }
}
