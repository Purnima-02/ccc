<?php

namespace Domain\API\Authentication\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MasterDetail extends Mailable
{
    use Queueable, SerializesModels;

    public User $user;
    public string $password;

    public function __construct(
        User $user,
        string $password
    )
    {
        $this->user = $user;
        $this->password = $password;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: env('MAIL_GENERAL'),
            replyTo: env('MAIL_GENERAL'),
            subject: 'Master Detail',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.authentication.master',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
