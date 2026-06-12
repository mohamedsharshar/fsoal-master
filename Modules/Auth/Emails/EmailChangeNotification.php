<?php

namespace Modules\Auth\Emails;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class EmailChangeNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $newEmail;
    public $isNewEmail;
    /**
     * Create a new message instance.
     */

    public function __construct($newEmail, $isNewEmail = false)
    {
        $this->newEmail = $newEmail;
        $this->isNewEmail = $isNewEmail;
    }

    /**
     * Build the message.
     */
    public function build(): self
    {
        $subject = $this->isNewEmail
            ? __('ms_lang.email_change_confirmation')
            : __('ms_lang.email_change_notification');

        return $this->subject($subject)
                    ->view('auth::emails.email-change-notification');
    }
}
