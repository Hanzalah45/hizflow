<?php

namespace App\Services\Integrations;

use App\Actions\Leads\SendLeadEmail;
use App\Models\CallRecord;
use App\Models\LeadSource;
use App\Models\Setting;
use App\Models\UnmatchedMessage;
use App\Services\Calls\ZoomConnection;
use App\Services\Email\InboundEmailConnection;
use App\Services\Engage\EngageSettings;
use App\Services\Messaging\WhatsAppConnection;
use App\Services\Notifications\SlackConnection;
use Illuminate\Support\Carbon;

/**
 * What each connection really is, in one vocabulary. A card says "Connected" only when credentials are stored, and even then it says
 * whether the connection has ever been proven against the provider. Nothing here calls a provider: this app has never been run against
 * a live Meta, Zoom, Google or Microsoft account, and the cards say so.
 *
 * States: connected (credentials stored), setup (can be connected here, not yet), built (code exists, nothing verified),
 *         notbuilt (does not exist), working (works and was exercised here).
 */
class IntegrationStatus
{
    public const LABELS = ['working' => 'Available', 'connected' => 'Connected', 'setup' => 'Setup required', 'built' => 'Built, not verified', 'notbuilt' => 'Not built'];

    /** @return list<array{key:string,name:string,state:string,summary:string,facts:array<string,string>,needs:list<string>}> */
    public function all(): array
    {
        return array_map(fn (array $i) => $i + ['plain' => $this->plain($i)],
            [$this->webhooks(), $this->whatsapp(), $this->mail(), $this->mailbox(), $this->slack(), $this->zoom(), $this->calendar()]);
    }

    /**
     * The same card in the words of the person who runs the business: what the connection gives them, how it stands right now, the steps
     * to connect it, and whether they can safely ignore it. The exact technical description stays on the card under "Technical details".
     *
     * @return array{title:string,status:array{0:string,1:string},gives:string,now:string,steps:list<string>,skip:?string,link:?array{0:string,1:string}}
     */
    private function plain(array $i): array
    {
        $on = $i['state'] === 'connected';
        $optional = $on ? ['ok', __('Connected')] : ['neutral', __('Optional, not connected')];
        $mailOff = ($i['facts']['Delivers to inboxes'] ?? '') === 'No';
        $sources = (string) ($i['facts']['Sources'] ?? '0');

        return match ($i['key']) {
            'webhooks' => [
                'title' => __('Your website form and other tools'), 'status' => ['ok', __('Ready to use')],
                'gives' => __('Every enquiry from your website form, or from a tool like Zapier or Make, becomes a lead in HizFlow by itself, with an owner and a reply deadline.'),
                'now' => $sources === '0' ? __('No source is set up yet.') : trans_choice(':count source is set up. Last lead received: :last.|:count sources are set up. Last lead received: :last.', (int) $sources, ['last' => mb_strtolower((string) ($i['facts']['Last lead received'] ?? __('none yet')))]),
                'steps' => ['Open Lead sources and create a source. A name like "Website enquiry form" is enough.', __('Copy the ready-made note on that page and send it to whoever looks after your website. They connect the form once.'), __('Press "Send test lead" on the source to watch a lead arrive.')],
                'skip' => null, 'link' => [route('sources.index'), __('Go to Lead sources')],
            ],
            'whatsapp' => [
                'title' => 'WhatsApp', 'status' => $on ? ['ok', __('Connected')] : ['warn', __('Not connected yet')],
                'gives' => __('Message your leads on WhatsApp from HizFlow, and see their replies in the Inbox.'),
                'now' => $on ? __('Your WhatsApp number is saved. It has not been checked against a live number yet, so send a first message to yourself and look at the result.')
                    : __('Not connected. Messages to leads are saved in their conversation, marked as simulated, but nothing is sent to anyone.'),
                'steps' => ['Open a WhatsApp Business account with Meta if you do not have one. Opening it is free. Meta charges you for conversations; HizFlow adds nothing.', __("On Meta's WhatsApp setup page, copy two things: the Phone number ID and a permanent access token. If this is new to you, ask the person who set up your WhatsApp Business account."), __('In Meta, write a first-message template (the message a new lead gets) and wait for Meta to approve it. That usually takes a few hours.'), __('An admin pastes the number ID, the token and the template name into the form on this card and saves it.')],
                'skip' => __('Not using WhatsApp with your leads? You can skip this card.'), 'link' => null,
            ],
            // A company that saved its own email account is no longer waiting for the server's.
            'mail' => WorkspaceMail::configured() ? [
                'title' => __('Email from HizFlow'), 'status' => ['ok', __('Your own account')],
                'gives' => __('Emails to your customers, booking emails and team alerts leave from your own address.'),
                'now' => __('Your own email account is saved. Press "Send me a test email" below to check that a message reaches you.').($mailOff ? ' '.__('Sign-in links and invitations still need an email service on the HizFlow server.') : ''),
                'steps' => [], 'skip' => null, 'link' => null,
            ] : [
                'title' => __('Email from HizFlow'), 'status' => $mailOff ? ['warn', __('Not working yet')] : ['ok', __('Connected, not tested')],
                'gives' => __('Sign-in and confirmation links, invitations to your team, and alerts by email. Without it, new people cannot confirm their email address and nobody gets email alerts.'),
                'now' => $mailOff ? __('No email service is connected on this HizFlow server yet, so no email goes out. HizFlow shows you invitation links to send yourself.')
                    : __('An email service is connected. Press "Send me a test email" below to check that a message reaches you.'),
                'steps' => ['Ask whoever looks after your HizFlow server, or your IT person, to connect an email sending service (for example Postmark, Mailgun, SendGrid, Amazon SES or your own SMTP account).', __('Ask them to set up your sender domain so that email reaches the inbox and not the spam folder.'), __('Come back here and press "Send me a test email".')],
                'skip' => null, 'link' => null,
            ],
            'mailbox' => [
                'title' => __('Customer replies by email'), 'status' => $optional,
                'gives' => __('When a customer replies to one of your emails, the reply appears in the Inbox and on their lead.'),
                'now' => $on ? __('The address is ready. Customer replies reach HizFlow once your email service forwards them to it.') : __('Not connected.'),
                'steps' => ['You need an email service that can forward replies (Postmark, Mailgun and SendGrid can) or a tool like Zapier or Make.', __('Choose a secret in the form below: at least 16 characters, like a password. Press "Save and show the address".'), __('Give that address and the secret to your email service, or to your developer.')],
                'skip' => __('Most small businesses can skip this at the start. You can still write to a lead from your own email with the Email button.'), 'link' => null,
            ],
            'slack' => [
                'title' => __('Alerts in Slack'), 'status' => $optional,
                'gives' => __('A message in a Slack channel when a hot lead arrives or a deadline is missed, so the whole team sees it at once.'),
                'now' => $on ? __('The Slack address is saved. Press "Send a test message" to see it arrive in your channel.') : __('Not connected. Slack alerts are skipped and noted in the Outbox.'),
                'steps' => [__('In Slack, pick the channel for alerts and add the "Incoming Webhooks" app to it (a Slack admin may need to do this).'), __('Slack shows an address that starts with https://hooks.slack.com. Copy it.'), __('Paste it in the form below, press "Save Slack address", then press "Send a test message".')],
                'skip' => __('No Slack? People are still told by email once email is connected.'), 'link' => null,
            ],
            'zoom' => [
                'title' => __('Phone calls (Zoom Phone)'), 'status' => $optional,
                'gives' => __('Calls made or received on Zoom Phone are written on the lead, including missed calls and, for managers, recordings.'),
                'now' => $on ? __('Zoom is connected. Calls appear on leads when Zoom reports them.') : __('Not connected.'),
                'steps' => ['You need a Zoom Phone licence (Zoom Meetings alone is not enough).', __('A Zoom administrator creates a small app in the Zoom App Marketplace and copies its "Secret Token".'), __('Paste the Secret Token in the form below and press "Save and show the address".'), __('Paste that address into the Zoom app as its event address, and press Validate in Zoom.')],
                'skip' => __('Not on Zoom Phone? Skip this card. The Call buttons still open your own phone or calling app.'), 'link' => null,
            ],
            default => [
                'title' => __('Calendars'), 'status' => ['neutral', __('Not available')],
                'gives' => __('HizFlow has its own Meetings list, with reminders and a file you can add to any calendar.'),
                'now' => __('It does not read or write Google or Outlook calendars, and it never invites anyone by itself.'),
                'steps' => [], 'skip' => null, 'link' => [route('meetings.index'), __('Open Meetings')],
            ],
        };
    }

    private function webhooks(): array
    {
        $sources = LeadSource::where('kind', 'webhook')->get();
        $last = $sources->max('last_used_at');

        return ['key' => 'webhooks', 'name' => __('Lead forms and webhooks'), 'state' => 'working',
            'summary' => __('Any form or tool that can send a signed request creates leads here. Exercised end to end, including with n8n.'),
            'facts' => ['Sources' => (string) $sources->count(), 'Last lead received' => $last ? $last->diffForHumans() : __('None yet')],
            'needs' => ['A source and its signing secret (Lead sources).']];
    }

    private function whatsapp(): array
    {
        $connected = WhatsAppConnection::isConnected();
        $cfg = config('hizflow.messaging.whatsapp');
        $facts = ['Phone number ID' => $connected ? $this->mask((string) WhatsAppConnection::phoneNumberId()) : __('Not set'), 'Access token' => $connected ? __('Stored encrypted, never shown again') : __('Not set'),
            'First-message template' => WhatsAppConnection::template()['name'] ?? __('Not set'), 'Proven against Meta' => __('No. This app has never sent a message through a live number.'),
            'Automatic first reply' => app(EngageSettings::class)->autoReplyEnabled() ? 'On' : __('Off'),
            'Platform webhook secret' => filled($cfg['app_secret'] ?? null) && filled($cfg['verify_token'] ?? null) ? __('Configured') : __('Not configured: incoming messages cannot be verified')];

        return ['key' => 'whatsapp', 'name' => __('WhatsApp Business (Cloud API)'), 'state' => $connected ? 'connected' : 'setup',
            'summary' => $connected ? 'Credentials are stored for this workspace. Sending and receiving are written to Meta\'s documentation and tested with signed fake payloads only.'
                : 'Until a number is connected, messages are only recorded in the lead\'s conversation, marked as simulated. Nothing leaves this app.',
            'facts' => $facts,
            'needs' => ['A Meta business account with the WhatsApp Business Platform enabled and a verified business.', __('A phone number ID and a permanent access token for it.'),
                __('A message template approved by Meta for the first message to a new lead.'), 'This app\'s webhook address and verify token entered in Meta\'s app settings, and the platform secrets set by the operator.']];
    }

    private function mail(): array
    {
        $mailer = (string) config('mail.default');
        $delivers = ! in_array($mailer, ['log', 'array', 'null'], true);

        return ['key' => 'mail', 'name' => __('Outgoing email (sign-in links, invitations and emails to leads)'), 'state' => 'built',
            'summary' => $delivers ? __('Verification, password reset and invitation emails are handed to the configured mail service. Tested with a fake mailer, never confirmed with a real inbox.')
                : __('The mail service is set to ":mailer", which does not deliver anything. People will not receive verification, reset or invitation emails until a real mail service is configured.', ['mailer' => $mailer]),
            'facts' => ['Mail service' => $mailer, 'Delivers to inboxes' => $delivers ? __('Configured, not confirmed') : 'No'],
            'needs' => ['An SMTP or mail-service account set by the operator in the server settings.', __('A sender domain with SPF and DKIM records so messages reach the inbox, not spam.')]];
    }

    private function mailbox(): array
    {
        $on = InboundEmailConnection::isConnected();
        $waiting = UnmatchedMessage::where('state', 'open')->count();

        return ['key' => 'mailbox', 'name' => __('Customer replies by email (inbound address)'), 'state' => $on ? 'connected' : 'setup',
            'summary' => __('HizFlow does not read Gmail or Outlook mailboxes. Instead a mail service or automation tool forwards each customer email to a signed address, and it appears in the Inbox and on the lead. Mail from an address that matches exactly one lead joins that lead; anything else waits for a person. Built here; never fed by a live mail service.'),
            'facts' => $on ? ['Signing secret' => __('Stored encrypted, never shown again'), 'Waiting for a person' => (string) $waiting, 'Proven against a mail service' => __('No. Only signed test requests have been received.')] : [],
            'needs' => ['A mail service with inbound parsing (Postmark, Mailgun, SendGrid and similar) or an automation tool such as n8n that can POST JSON with an HMAC signature.', __('A mailbox or alias that forwards customer replies to it.'), __('Not built: Gmail or Outlook OAuth mailbox sync, threading by header, attachments.')]];
    }

    private function slack(): array
    {
        $on = SlackConnection::isConnected();
        $tested = Setting::get('notify.slack_tested_at');

        return ['key' => 'slack', 'name' => __('Alerts to Slack and email'), 'state' => $on ? 'connected' : 'setup',
            'summary' => __('Hot-lead, reply, handover and follow-up alerts are sent to the owner by email (when the mail service delivers) and to a Slack channel (when a webhook is saved). Each alert shows on the Outbox page as sent, skipped (with why) or failed. WhatsApp group alerts are not offered: the WhatsApp Cloud API cannot post to ordinary groups.'),
            'facts' => ['Slack webhook' => $on ? __('Saved, stored encrypted') : __('Not saved'), 'Slack test message' => $tested ? __('Accepted :ago', ['ago' => Carbon::parse($tested)->diffForHumans()]) : __('Not sent yet'), 'Email alerts' => SendLeadEmail::delivers() ? __('The mail service delivers') : __('The mail service does not deliver, so email alerts are skipped')],
            'needs' => ['A Slack incoming webhook for the channel (created in Slack by a workspace admin).', __('A real mail service for email alerts.')]];
    }

    private function zoom(): array
    {
        $connected = ZoomConnection::isConnected();
        $last = CallRecord::max('updated_at');
        $facts = $connected
            ? ['Webhook secret' => __('Stored encrypted, never shown again'), 'Zoom account ID' => ZoomConnection::accountId() ?? __('Not restricted'), 'Calls recorded' => (string) CallRecord::count(),
                'Last call event' => $last ? Carbon::parse($last)->diffForHumans() : __('None received yet'), 'API credentials (history, recordings)' => ZoomConnection::hasApi() ? (Setting::get('zoom.api_checked_at') ? __('Zoom issued a token :ago', ['ago' => Carbon::parse(Setting::get('zoom.api_checked_at'))->diffForHumans()]) : __('Saved, not checked with Zoom yet')) : __('Not saved'),
                'Last history read' => Setting::get('zoom.last_sync_at') ? Carbon::parse(Setting::get('zoom.last_sync_at'))->diffForHumans().(Setting::get('zoom.last_sync_error') ? ' (last attempt failed: '.Setting::get('zoom.last_sync_error').')' : '') : __('Never'),
                'Proven against Zoom' => Setting::get('zoom.api_checked_at') ? __('The API credentials were accepted by Zoom. No live call event has been confirmed unless calls appear above.') : __('No. Only signed test events have been processed; no live Zoom account has delivered one.')]
            : [];

        return ['key' => 'zoom', 'name' => __('Zoom Phone'), 'state' => $connected ? 'connected' : 'setup',
            'summary' => 'Call events from Zoom Phone (ringing, answered, missed, rejected, voicemail, ended, recording available) are recorded on leads when Zoom delivers them. Built from Zoom\'s documentation. With Server-to-Server OAuth credentials it also reads call history hourly and plays recordings for managers. It does not place calls or watch calls live: the Call buttons open your phone or Zoom app, and the call joins the lead when Zoom reports it.',
            'facts' => $facts,
            'needs' => ['A Zoom Phone licence on the Zoom account (not ordinary Zoom Meetings).', __('A Zoom app created in the Zoom App Marketplace with Event Subscriptions on, subscribed to the Zoom Phone call events, with its Secret Token copied here.'),
                'This workspace\'s webhook address pasted into that app as the Event notification endpoint URL, then validated in Zoom.', __('Optional for history and recordings: a Server-to-Server OAuth app with the Phone call history and recording read scopes.'), __('A Zoom administrator who owns the app. Zoom may review an app before other accounts can install it.')]];
    }

    private function calendar(): array
    {
        return ['key' => 'calendar', 'name' => __('Calendars'), 'state' => 'notbuilt',
            'summary' => __('HizFlow has its own Meetings list: plan, move, cancel and close meetings with a lead, an overlap check per owner, a reminder to the owner and a downloadable .ics file. Nothing is written to Google or Outlook, nobody is invited by HizFlow, and free/busy of a real calendar is not read.'),
            'facts' => [], 'needs' => ['For two-way sync: a Google or Microsoft calendar app registration (OAuth) set up by the operator and the consent of each person. Not built.']];
    }

    private function mask(string $value): string
    {
        return strlen($value) <= 4 ? '••••' : str_repeat('•', strlen($value) - 4).substr($value, -4);
    }
}
