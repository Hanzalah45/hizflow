<?php

namespace App\Mail;

use App\Models\Setting;
use App\Services\Integrations\WorkspaceMail;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** A plain-text email to a customer about their own booking: confirmation, reminder or cancellation. Sent from the platform address in the business's name. */
class BookingEmail extends Mailable
{
    public function __construct(public readonly string $subjectLine, public readonly string $text, private readonly string $workspaceName, private readonly ?string $replyAddress = null) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(WorkspaceMail::fromAddress(), $this->workspaceName),
            replyTo: $this->replyAddress ? [new Address($this->replyAddress, $this->workspaceName)] : [],
            subject: $this->subjectLine,
        );
    }

    public function content(): Content
    {
        $with = ['body' => $this->text, 'workspaceName' => $this->workspaceName, 'senderName' => null, 'signature' => Setting::get('mail.customer_signature'),
            'subjectLine' => $this->subjectLine, 'footer' => __('You are getting this because you booked a time with :name.', ['name' => $this->workspaceName])];

        return Setting::get('mail.customer_styled') === '1'
            ? new Content(html: 'emails.customer-html', text: 'emails.booking', with: $with)
            : new Content(text: 'emails.booking', with: $with);
    }
}
