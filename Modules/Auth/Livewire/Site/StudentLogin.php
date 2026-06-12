<?php

namespace Modules\Auth\Livewire\Site;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class StudentLogin extends Component
{


  public $email;
    public $password;
    public $remember = false;

    public function mount()
    {
        if (Cookie::has('student_remember_email')) {
            $this->email = Cookie::get('student_remember_email');
            $this->remember = true;
        }
    }


     public function student_login()
    {


          $this->validate([
              'email' => [
                  'required',
                  'email'

              ],
              'password' => [
                    'required',

                ]


          ], [
              'email.required' => __('The email field is required.'),
              'email.email'    => __('The email must be a valid email address.'),

              'password.required' => __('The password field is required.'),

          ]);




    $user = User::where('email', $this->email)->first();
if (!$user || $user->role_id != 4 || $user->status !== "active") {
    $this->addError('email', 'بيانات تسجيل الدخول غير صحيحة');
    return;
}

if ($user->can_login !== 1) {
    $this->addError('email', 'تم ايقاف حسابك من قبل الاب');
    return;
}






              ///////////////////////////////two factor otp/////////////////////////////
              $user = User::where('email', $this->email)->first();
              if ($user && Hash::check($this->password, $user->password)
                 && $user->allowtwofactor) {
                  Cookie::queue('user_id', $user->id, 60 * 60);
                  $this->dispatch('openModal_twofactor');
                return;
              }
            ///////////////////////////////////////////////////////////


            if (Auth::guard('web')->attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {

                if ($this->remember) {
                    Cookie::queue('student_remember_email', $this->email, 30 * 24 * 60); // 30 يوم
                } else {
                    Cookie::queue(Cookie::forget('student_remember_email'));
                }

                session()->flash('success', 'تم تسجيل الدخول بنجاح ');
                return redirect()->route('home');
            }




        if (Auth::guard('web')->attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            session()->flash('success', 'تم تسجيل الدخول بنجاح ');
            return redirect()->route('home');
        }

        $this->addError('email', 'بيانات تسجيل الدخول غير صحيحة');
    }
    public function render()
    {
        return view('auth::livewire.site.student-login');
    }
}
