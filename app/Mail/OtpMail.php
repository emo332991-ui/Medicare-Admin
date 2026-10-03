<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OtpMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param string $otp      The 6-digit OTP code
     * @param string $type     'login' | 'register' | 'password_reset'
     * @param string $userName Optional display name
     */
    public function __construct(
        public string $otp,
        public string $type = 'login',
        public string $userName = ''
    ) {}

    public function envelope(): Envelope
    {
        $subject = match ($this->type) {
            'password_reset' => 'MediCare – Password Reset Code',
            'register'       => 'MediCare – Verify Your Email',
            default          => 'MediCare – Your Verification Code',
        };

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.otp');
    }
}
