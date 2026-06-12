<?php

namespace Modules\Auth\Emails;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class TeacherCompleteRegisterMail extends Mailable
{
    use Queueable, SerializesModels;

  
    public $user;
    public function __construct($user) {
      $this->user = $user;
    }
  
    public function build(): self
    {
           return $this->subject(__('teacher complete register')) 
                ->view('auth::emails.teacher-complete-register')              
                ->with(['user' => $this->user]);  
    }


}
