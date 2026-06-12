<?php

namespace Modules\Auth\Emails;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class ReferralEarnNotification extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */

    public function __construct(public $referral, public $expires)
    {
    }

    /**
     * Build the message.
     */
    public function build(): self
    {
        $subject = match ($this->expires) {
             '3days' => __('ms_lang.referral_bonus_expiring_soon'),
             '1day' => __('ms_lang.referral_bonus_expires_today'),
             default => __('ms_lang.referral_earn_notification_subject'),
        };

        return $this->subject($subject)
                    ->view('auth::emails.referral-earn-notification', ['subject' => $subject]);
    }
}
