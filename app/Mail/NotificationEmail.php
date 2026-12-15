<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** An internal alert (a hot lead, a reply, an overdue follow-up) sent to a team member. HTML with a button to the lead, plus the plain-text version, from the platform address. */
class NotificationEmail extends Mailable
{
    public function __construct(public readonly string $subjectLine, public readonly string $text, public readonly ?string $leadUuid = null) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: str_replace(["\r", "\n"], ' ', $this->subjectLine));
    }

    public function content(): Content
    {
        return new Content(markdown: 'emails.notification-html', text: 'emails.notification', with: ['body' => $this->text, 'heading' => str_replace(["\r", "\n"], ' ', $this->subjectLine), 'leadUuid' => $this->leadUuid]);
    }
}
