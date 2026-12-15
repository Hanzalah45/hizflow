<?php

namespace App\Notifications;

use App\Models\Invitation;
use App\Models\Workspace;
use App\Support\Roles;
use App\Support\Say;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** The emailed invitation. The link carries the one-time token; only its hash is stored in the database. */
class WorkspaceInvitation extends Notification
{
    public function __construct(private readonly Workspace $workspace, private readonly string $role, private readonly string $token, private readonly string $inviterName, ?string $locale = null)
    {
        $this->locale = $locale ?? app()->getLocale();   // the person invited has no account yet: the message is written in the language of the person who invited them
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return Say::inLocale($this->locale, fn () => (new MailMessage)
            ->subject(__('You are invited to :workspace on :app', ['workspace' => $this->workspace->name, 'app' => config('app.name')]))
            ->greeting(__('Join :workspace on HizFlow', ['workspace' => $this->workspace->name]))
            ->line(__(':inviter invited you to join :workspace as :role.', ['inviter' => $this->inviterName, 'workspace' => $this->workspace->name, 'role' => __(Roles::label($this->role))]))
            ->line(match ($this->role) {
                'admin' => __('As an admin you can work enquiries and change the team and settings.'),
                'manager' => __('As a manager you can work enquiries, review calls and see the team\'s reports.'),
                'viewer' => __('As a viewer you can see enquiries and reports, but not change them.'),
                'owner' => __('As an owner you manage the workspace, billing and team.'),
                default => __('As a member you can reply to and work the enquiries given to you.'),
            })
            ->action(__('Review the invitation'), route('invitations.show', $this->token))
            ->line(__('The link works for :days days and only for this email address. If you did not expect this, ignore the message.', ['days' => Invitation::VALID_DAYS])));
    }
}
