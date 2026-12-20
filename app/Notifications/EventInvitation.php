<?php

namespace App\Notifications;

use App\Models\Event;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Uitnodiging voor een nieuw agenda-item. Wordt verstuurd na het opslaan (zie CreateEvent).
 */
class EventInvitation extends Notification
{
    use Queueable;

    public function __construct(public Event $event, public User $invitedBy) {}

    /**
     * @return array<int, string>
     */
    public function via(User $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(User $notifiable): MailMessage
    {
        $when = ucfirst($this->event->date->translatedFormat('l j F \o\m H:i'));

        return (new MailMessage)
            ->subject('Uitnodiging: '.$this->event->title)
            ->greeting('Hoi '.$notifiable->displayName().',')
            ->line($this->invitedBy->displayName().' nodigt je uit voor **'.$this->event->title.'**.')
            ->line('📅 '.$when)
            ->when($this->event->description, fn (MailMessage $mail) => $mail->line((string) $this->event->description))
            ->action('Geef aan of je komt', route('agenda.show', $this->event))
            ->salutation('Tot dan!');
    }
}
