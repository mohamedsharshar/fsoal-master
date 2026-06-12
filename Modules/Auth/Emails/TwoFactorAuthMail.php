<?php

namespace Modules\Auth\Emails;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class TwoFactorAuthMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public $user;
    public $verification;
    public function __construct($user,$verification) {
      $this->user = $user;
      $this->verification = $verification;
    }
    /**
     * Build the message.
     */
    public function build(): self
    {
           return $this->subject(__('Two factor authentication')) 
                ->view('auth::emails.two-factor-otp')              
                ->with(['user' => $this->user,'verification' => $this->verification]);  
    }


}
