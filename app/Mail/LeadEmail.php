<?php

namespace App\Mail;

use App\Models\Setting;
use App\Services\Integrations\WorkspaceMail;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * A plain-text email from a person at the workspace to a lead. It is sent from the platform's address with the person's name, and replies go
 * to the person's own address: HizFlow does not read mailboxes, so a reply arrives in their ordinary inbox and not in this app.
 */
class LeadEmail extends Mailable
{
    public function __construct(
        public readonly string $subjectLine,
        public readonly string $text,
        private readonly string $senderName,
        private readonly string $senderEmail,
        private readonly string $workspaceName,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(WorkspaceMail::fromAddress(), "{$this->senderName} ({$this->workspaceName})"),
            replyTo: [new Address($this->senderEmail, $this->senderName)],
            subject: $this->subjectLine,
        );
    }

    public function content(): Content
    {
        $signature = Setting::get('mail.customer_signature');
        $with = ['body' => $this->text, 'senderName' => $this->senderName, 'workspaceName' => $this->workspaceName, 'signature' => $signature, 'subjectLine' => $this->subjectLine,
            'footer' => __('You can reply to this email to answer :name directly.', ['name' => $this->senderName])];

        // Plain text always; a styled HTML version as well when the workspace chose it (Settings, Workspace, Emails to customers).
        return Setting::get('mail.customer_styled') === '1'
            ? new Content(html: 'emails.customer-html', text: 'emails.lead', with: $with)
            : new Content(text: 'emails.lead', with: $with);
    }
}
