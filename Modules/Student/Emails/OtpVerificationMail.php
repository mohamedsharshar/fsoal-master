<?php

namespace Modules\Student\Emails;

use App\Models\User;
use App\Models\Verification;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class OtpVerificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $otp;
    public $expiresAt;

    /**
     * Create a new message instance.
     */
    public function __construct(User $user, Verification $verification)
    {
        $this->user = $user;
        $this->otp = $verification->code;
        $this->expiresAt = $verification->expire;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'رمز التحقق من البريد الإلكتروني - ' . config('app.name'),
            from: config('mail.from.address', 'noreply@example.com'),
            replyTo: config('mail.from.address', 'noreply@example.com'),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'student::emails.otp-verification',
            // text: 'student::emails.otp-verification-text',
            with: [
                'user' => $this->user,
                'otp' => $this->otp,
                'expiresAt' => $this->expiresAt,
                'appName' => config('app.name'),
                'appUrl' => config('app.url'),
            ],
        );
    }
}
