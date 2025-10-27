<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class PostSummaryMail extends Mailable implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $recipientName,
        public int $postId,
        public string $postTitle,
        public string $postSummary,
        public string $authorName,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New post: ' . $this->postTitle
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.post-summary',
            with: [
                'recipientName' => $this->recipientName,
                'postId' => $this->postId,
                'postTitle' => $this->postTitle,
                'postSummary' => $this->postSummary,
                'authorName' => $this->authorName,
                'appName' => config('app.name'),
                'postUrl' => route('posts.show', $this->postId),
            ]
        );
    }
}
