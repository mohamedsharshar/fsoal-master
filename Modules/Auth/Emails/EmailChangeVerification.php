<?php

namespace Modules\Auth\Emails;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class EmailChangeVerification extends Mailable
{
    use Queueable, SerializesModels;

    public $otp;
    /**
     * Create a new message instance.
     */
    public function __construct($otp) {
        $this->otp = $otp;
    }

    /**
     * Build the message.
     */
    public function build(): self
    {
        return $this->subject(__('ms_lang.email_change_verification'))
                    ->view('auth::emails.email-change-verification');
    }
}
