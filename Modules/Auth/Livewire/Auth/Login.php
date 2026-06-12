<?php

namespace Modules\Auth\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Login extends Component
{
    public $email_phone = '';//email or phone
    public $password = '';
    public $remember = false;
    public $fieldType = 'email';

    protected $rules = [
        'email' => 'required',
        'password' => 'required',
    ];






    public function mount($guard = null){
          // dd($guard);
    }


    public function render()
    {
        return view('auth::livewire.auth.login')->layout('auth::layouts.app');
    }




    public function login()
    {
      
        
        $fieldType = filter_var($this->email_phone, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';
        $this->fieldType = $fieldType;
        $this->validate([
            'email_phone' => $this->getAuthRules($fieldType),
            'password' => 'required',
        ]);

        if (Auth::attempt([$fieldType => $this->email_phone, 'password' => $this->password], $this->remember)) {
            session()->regenerate();

            return redirect()->intended('dashboard');
        }

        $this->addError('email_phone', __('auth.The provided credentials do not match our records.'));
    }
    public function getAuthRules($fieldType)
    {
              if($fieldType == 'email'){
                return 'required|email';
              }else{
                return '';
              }
    }












}
