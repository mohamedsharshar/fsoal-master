<?php

namespace Modules\Auth\Emails;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ForceSetUserPassword extends Mailable
{
    use Queueable, SerializesModels;

    public $verificationData;

    public function __construct($verification)
    {
        $this->verificationData = $verification;
    }

    public function build(): self
    {
        return $this->subject(__('ms_lang.youve_invited_to_join'))
                    ->view('auth::emails.force-set-password')
                    ->with([
                        'verificationData' => $this->verificationData,
                    ]);
    }
}
