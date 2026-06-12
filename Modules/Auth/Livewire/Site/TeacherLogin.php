<?php

namespace Modules\Auth\Livewire\Site;

use App\Models\User;
use App\Models\Verification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Livewire\Component;

class TeacherLogin extends Component
{


  public $email;
  public $password;
  public $rememberme = false;
  public $user, $guard = 'teacher';
  public $remember = true;

  protected $rules = [
    'email' => 'required|email',
    'password' => 'required|min:6',
  ];




  public function render()
  {
    return view('auth::livewire.site.teacher-login');
  }





  public function teacher_login()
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


    $check = $this->checkemail($this->email);
    if (!$check) {
      $user = User::where('email', $this->email)->first();
      if ($user && $user->status == 'pending') {
        $this->addError('email', 'حسابك قيد المراجعة، يُرجى الانتظار لحين الموافقة عليه.');
        $this->dispatch('status_pending', [
          'title' => __('auth.finish.title'),
          'text' => __('auth.finish.description'),
          'icon' => 'success'
        ]);
      } else if ($user->force_reset_pswrd) {

        $verification = Verification::create([
          'token' => Str::random(32),
          'email' => $user->email,
          'expire' => time() + 60 * 60 * 24,
          'type' => 'teacher',
          'user_id' => $user->id,
        ]);

        return $this->redirect("/verify-password-callback/{$verification->token}");
      } else if (($user->status == 'draft' || $user->register_steps < 8) && $user->email_verified_at) {

        $verification = Verification::create([
          'token' => Str::random(32),
          'email' => $user->email,
          'expire' => time() + 60 * 60 * 24,
          'type' => 'teacher',
          'user_id' => $user->id
        ]);

        return $this->redirect("/register/teacher/{$verification->token}");
      } else {
        $this->addError('email', 'البريد الالكتروني أو كلمة المرور غير صحيحة ❌');
      }
      return;
    }




    ///////////////////////////////two factor otp/////////////////////////////
    $user = User::where('email', $this->email)->first();
    if (
      $user && Hash::check($this->password, $user->password)
      && $user->allowtwofactor
    ) {
      Cookie::queue('user_id', $user->id, 60 * 60);
      $this->dispatch('openModal_twofactor');
      return;
    }
    ///////////////////////////////////////////////////////////




    //////////////////////////////////////////////////////////

    if (Auth::guard('web')->attempt([
      'email' => $this->email,
      'password' => $this->password
    ], $this->remember)) {
      session()->regenerate();
      return redirect('/');
    }


    $this->addError('email', 'البريد الالكتروني أو كلمة المرور غير صحيحة ❌');
  }

  public function checkemail($email)
  {
    $user = User::where('email', $email)->first();
    $check = Hash::check($this->password, $user->password);
    if ($user && $check) {
      if ($user->role_id != 3) {
        return false;
      } else {
        return true;
      }
    } else {
      return false;
    }
  }


  public function updatedEmail($value)
  {
    $this->resetErrorBag('email');
    if (!$value) {
      return;
    }

    $user = User::where('email', $value)->first();
    if ($user && $user->status === 'pending') {
      $this->addError('email', 'حسابك قيد المراجعة، يُرجى الانتظار لحين الموافقة عليه.');
    }
  }
}
