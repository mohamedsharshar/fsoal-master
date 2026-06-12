<?php

namespace Modules\Auth\Emails;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VerifyUserPassword extends Mailable
{
    use Queueable, SerializesModels;

    public $verificationData;

    public function __construct($verification)
    {
        $this->verificationData = $verification;
    }

    public function build(): self
    {
        return $this->subject(__('Verify User Password'))
                    ->view('auth::emails.verify-password')
                    ->with([
                        'verificationData' => $this->verificationData,
                    ]);
    }
}
