<?php

namespace Modules\Auth\Livewire\Site;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class ParentLogin extends Component
{
    public $email, $password;
    public $remember = false;

    protected $rules = [
        'email'    => 'required|email',
        'password' => 'required|min:6',
    ];

    protected $messages = [
        'email.required'    => 'البريد الإلكتروني مطلوب',
        'email.email'       => 'صيغة البريد الإلكتروني غير صحيحة',
        'password.required' => 'كلمة المرور مطلوبة',
        'password.min'      => 'كلمة المرور يجب أن تكون 6 أحرف على الأقل',
    ];

    public function mount()
    {
        if (Cookie::has('parent_remember_email')) {
            $this->email = Cookie::get('parent_remember_email');
            $this->remember = true;
        }
    }

    public function login()
    {
        $this->validate();

        $user = User::where('email', $this->email)->first();

        if (!$user || $user->role_id != 5 || $user->status !== "active") {
            $this->addError('email', 'بيانات تسجيل الدخول غير صحيحة');
            return;
        }

        if ($user && Hash::check($this->password, $user->password) && $user->allowtwofactor) {
            Cookie::queue('user_id', $user->id, 60 * 60);
            $this->dispatch('openModal_twofactor');
            return;
        }

        if (Auth::guard('web')->attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            if ($this->remember) {
                Cookie::queue('parent_remember_email', $this->email, 30 * 24 * 60); // 30 يوم
            } else {
                Cookie::queue(Cookie::forget('parent_remember_email'));
            }

            session()->flash('success', 'تم تسجيل الدخول بنجاح ');
            return redirect()->route('home');
        }

        $this->addError('email', 'بيانات تسجيل الدخول غير صحيحة');
    }

    public function render()
    {
        return view('auth::livewire.site.parent-login');
    }
}
