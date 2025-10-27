<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class VerificationCodeMail extends Mailable implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $recipientName,
        public string $code,
        public string $type // "registration" | "login"
    ) {
    }

    public function envelope(): Envelope
    {
        $subject = $this->type === 'registration'
            ? 'Confirm your email — Verification code'
            : 'Your login verification code';

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.verification-code',
            with: [
                'recipientName' => $this->recipientName,
                'code' => $this->code,
                'type' => $this->type,
                'appName' => config('app.name'),
                'appUrl' => config('app.url'),
            ]
        );
    }
}
