<?php

namespace Modules\Auth\Emails;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class UserCompleateRegisterMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public $user;
    public function __construct($user) {
      $this->user = $user;
    }
    /**
     * Build the message.
     */
    public function build(): self
    {
           return $this->subject(__('complete register')) 
                ->view('auth::emails.user-complete-register')              
                ->with(['user' => $this->user]);  
    }


}
