<?php

namespace Modules\Auth\Livewire\Site;

use App\Models\Referrals;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserDetail;
use App\Models\Verification;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Livewire\Attributes\Url;
use Livewire\Component;
use Modules\Auth\Emails\WelcomeUserMail;

class TeacherRegister extends Component
{

  public $email;
  public $password;
  public $policy;
  public $mailme;
  public $user;
  public $guard = "teacher";
  public $name, $inputstatus, $google_id, $facebook_id;

  #[Url]
  public  $invitation = null;



  public function mount($email = null, $name = null, $inputstatus = null, $google_id = null, $facebook_id = null)
  {
    if ($email) {
      $this->email = $email;
    }
    if ($name) {
      $this->name = $name;
    }
    if ($inputstatus) {
      $this->inputstatus = $inputstatus;
    }

    //dd($email);
    //  if($google_id){ $this->google_id=$google_id; }
    //  if($facebook_id){ $this->facebook_id=$facebook_id; }
  }




  public function render()
  {
    return view('auth::livewire.site.teacher-signup')
      ->layout('site::livewire.site.layouts.app');
  }

  public function teacher_register()
  {
    //Cookie::queue('user_id', 33,60);

    $this->validate([
      'email' => [
        'required',
        'string',
        'email',
        'max:255',
        'regex:/^[a-zA-Z0-9"\'.,*+\-=_#$%&^@()?\s]+$/',
      ],
      'password' => [
        'required',
        'string',
        'min:8',
        'max:30',
        'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@#$%^&*()_+\-=\[\]{}|;:\'",.<>\/?\\!]).+$/',
      ],
      'policy' => 'required|accepted',
      'mailme' => 'nullable',
    ], [
      'email.required'   => __('auth.email.required'),
      'email.email'      => __('auth.email.email'),
      'email.regex'      => __('auth.email.regex'),
      'email.max'        => __('auth.email.max'),

      'password.required' => __('auth.password.required'),
      'password.regex'    => __('auth.password.regex'),
      'password.min'      => __('auth.password.min'),
      'password.max'      => __('auth.password.max'),

      'policy.required'   => __('auth.policy.required'),
      'policy.accepted'   => __('auth.policy.accepted'),
    ]);


    $check = $this->checkemail($this->email);
    if (!$check) {
      $this->addError('email', __('This email is already taken.'));
      return;
    }


    $userName = 'teacher_' . Str::random(5);
    $newuser = User::updateOrCreate([
      'email' => $this->email
    ], [
      'name' => '',
      'name_en' => '',
      'lname' => '',
      'username' => $userName,
      'password' => Hash::make(value: $this->password),
      'role_id' => 3,
      'register_steps' => 3
    ]);

    $userDetail = UserDetail::updateOrCreate([
      'user_id' => $newuser->id,
    ], [
      'is_open_notifications' => $this->mailme ? 'Y' : 'N'
    ]);


    $this->user = $newuser;

    if ($this->invitation) {
      $inviter = User::where('referral_code', $this->invitation)->first();



      if ($inviter) {
        Referrals::create([
          'referrer_id' => $inviter->id,
          'referred_id' => $newuser->id,
          'referred_status' => Referrals::STATUS_GRANTED,
          'expired_at' => now()->addDays(30),
        ]);


        $transaction = Transaction::create([
          'from_user_id' => $inviter->id,
          'to_user_id' => $newuser->id,
          'amount' => 20,
          'status' => 'pending',
          'old_balance' => 0,
          'type' => Transaction::TYPE_REFERRAL_EARN,
        ]);

        $balance = $newuser->balance()->firstOrCreate();

        $balance->update([
          'bonus' => $balance->bonus + 20,
        ]);

        $transaction->update([
          'status' => 'completed',
          'new_balance' => 20,
        ]);
      }
    }

    if ($this->inputstatus == null) {
      Mail::to($this->email)->send(new WelcomeUserMail($newuser));


      Cookie::queue('user_id', $newuser->id, 60);


      $this->reset(['email', 'password', 'policy', 'mailme']);
      $this->dispatch('openModal_teacherOtp');
      $this->dispatch('sendOtpTeacher');
    } else {

      $verification = Verification::create([
        'type' => 'teacher',
        'user_id' => $newuser->id,
        'code' => rand(100000, 999999),
        'token' => Str::random(60),
        'email' => $newuser->email,
        'phone' => $newuser->phone,
        'expire' => time() + (60 * 60), // 1 hour expiration
      ]);

      //$this->verification = $verification;
      $user = User::find($newuser->id);
      $user->status = 'draft';
      $user->register_steps = 3;
      $user->email_verified_at = now();
      $user->save();

      $user->save();
      Cookie::queue('user_id', $newuser->id, 60);
      Cookie::queue('verification_id', $verification->id, 60);


      return redirect()->route('teacher_register', ['guard' => 'teacher', 'token' => $verification->token]);
    }



    //$this->dispatch('resetTimer');

  }



  public function checkemail($email)
  {
    $user = User::where('email', $email)->first();
    if ($user) {
      if ($user->register_steps < 8 && $user->status == 'draft' && $user->role_id == 3) {
        return true;
      } else {
        return false;
      }
    } else {
      return true;
    }
  }
}
