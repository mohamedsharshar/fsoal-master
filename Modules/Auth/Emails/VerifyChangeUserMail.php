<?php

namespace Modules\Auth\Emails;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Auth;

class VerifyChangeUserMail extends Mailable
{
    use Queueable, SerializesModels;

    public $verificationData;
    public $user;

    public function __construct($verification, $user)
    {
        $this->verificationData = $verification;
        $this->user = $user;
    }

    public function build(): self
    {
        return $this->subject(__('OTP Verification'))
                    ->view('auth::emails.verify-change-email')
                    ->with([
                        'verificationData' => $this->verificationData,
                        'user' => $this->user
                    ]);
    }
}
