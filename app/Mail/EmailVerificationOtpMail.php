<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EmailVerificationOtpMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    public readonly string $recipientName;

    public function __construct(
        User|string $recipient,
        public readonly string $otpCode,
        public readonly int $expiresInMinutes = 10
    ) {
        $this->recipientName = $recipient instanceof User ? $recipient->full_name : $recipient;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your AgencyTrust BD Verification Code (' . $this->otpCode . ')',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.verify-email-otp',
        );
    }
}
