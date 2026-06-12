<?php

namespace Modules\Auth\Emails;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PasswordChangeNotification extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $date;
    public $isNewEmail;
    /**
     * Create a new message instance.
     */

    public function __construct($date)
    {
        $this->date = $date;
    }

    /**
     * Build the message.
     */
    public function build(): self
    {

        return $this->subject(__('ms_lang.email_change_notification'))
            ->view('auth::emails.password-change-notification', [
                'date' => $this->date
            ]);
    }
}
