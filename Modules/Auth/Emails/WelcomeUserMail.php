<?php

namespace Modules\Auth\Emails;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class WelcomeUserMail extends Mailable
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
           return $this->subject(__('auth.WelcomeUserMail')) 
                ->view('auth::emails.welcome')              
                ->with(['user' => $this->user]);  
    }


}
