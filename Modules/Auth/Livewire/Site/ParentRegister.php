<?php

namespace Modules\Auth\Livewire\Site;

use App\Models\User;
use App\Models\UserDetail;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Modules\Auth\Emails\WelcomeUserMail;

class ParentRegister extends Component
{

    public $full_name;
    public $email;
    public $password;
    public $date_of_birth;
    public $gender;
    public $policy;
    public $mailme;
    public $user;

    public $inputstatus, $name;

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
    }


    public function render()
    {
        return view('auth::livewire.site.parent-signup',[
            
        ])
            ->layout('site::livewire.site.layouts.app');
    }





    public function parent_register()
    {

        $this->validate([
            'full_name' => [
                'required',
                'string',
                'min:5',
                'max:255',
                'regex:/^[\p{L}\s]+$/u',
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'regex:/^[a-zA-Z0-9\"\'\,\.\*\+\-\=\_\#\$\%\&\^\@\(\)\?]+$/',
            ],
            'password' => [
                'required',
                'min:8',
                'max:30',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@#$%^&*()_+\-=\[\]{}|;:\'",.<>\/?\\!])[A-Za-z\d@#$%^&*()_+\-=\[\]{}|;:\'",.<>\/?\\!]+$/',
            ],
            'date_of_birth' => [
                'required',
                'date',
                'before:-25 years',
            ],
            'gender' => 'required|in:male,female',
            'mailme' => 'nullable',
        ], [
            'full_name.required' => __('auth.full_name.required'),
            'full_name.min' => __('auth.full_name.min'),
            'full_name.max' => __('auth.full_name.max'),
            'full_name.regex' => __('auth.full_name.regex'),

            'email.required' => __('auth.email.required'),
            'email.email' => __('auth.email.email'),
            'email.regex' => __('auth.email.regex'),
            'email.max' => __('auth.email.max'),

            'password.required' => __('auth.password.required'),
            'password.regex' => __('auth.password.regex'),
            'password.min' => __('auth.password.min'),
            'password.max' => __('auth.password.max'),

            'date_of_birth.required' => __('auth.date_of_birth.required'),
            'date_of_birth.date' => __('auth.date_of_birth.date'),
            'date_of_birth.before' => __('auth.date_of_birth.before'),

            'gender.required' => __('auth.gender.required'),
            'gender.in' => __('auth.gender.in'),
        ]);


        $check = $this->checkemail($this->email);
        if (!$check) {
            $this->addError('email', __('This email is already taken.'));
            return;
        }


        $userName = 'parent_' . Str::random(5);
        $newuser = User::updateOrCreate([
            'email' => $this->email
        ], [
            'name' => $this->full_name,
            'name_en' => $this->full_name,
            'lname' => $this->full_name,
            'username' => $userName,
            'password' => Hash::make($this->password),
            'gender' => $this->gender,
            'date_of_birth' => $this->date_of_birth,
            'role_id' => 5,
            'register_steps' => 1,
            'status' => 'pending',
        ]);

        $userDetail = UserDetail::updateOrCreate([
            'user_id' => $newuser->id,
        ], [
            'is_open_notifications' => $this->mailme ? 'Y' : 'N',

        ]);


        $this->user = $newuser;
        Cookie::queue('user_id', $newuser?->id, 60);


        if ($this->inputstatus == null) {
            Mail::to($this->email)->send(new WelcomeUserMail($newuser));

            $this->reset(['full_name', 'email', 'password', 'date_of_birth', 'gender', 'policy', 'mailme']);
            $this->dispatch('openModal_parentOtp');
            $this->dispatch('sendOtpParent');
        } else {
            $newuser->update([
                'register_steps' => 8,
                'status' => 'active'
            ]);
            auth()->guard('web')->login($newuser);
            return redirect()->route('home');
        }


        //$this->dispatch('resetTimer');

    }



    public function checkemail($email)
    {
        $user = User::where('email', $email)->first();
        if ($user) {
            if ($user->register_steps < 8) {
                return true;
            } else {
                return false;
            }
        } else {
            return true;
        }
    }
}
