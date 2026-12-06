<?php

namespace App\Mail;

use App\Models\Patient;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PatientNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Patient $patient,
        public string  $riskLevel,
        public string  $customMessage,
        public string  $senderName = 'MediCare Team'
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'MediCare – Health Status Notification for ' . $this->patient->name,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.patient-notification',
        );
    }
}
