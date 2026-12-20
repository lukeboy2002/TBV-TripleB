<?php

namespace App\Actions\Agenda;

use App\Enums\AttendanceStatus;
use App\Models\Event;
use App\Models\EventAttendance;
use App\Models\User;
use App\Notifications\EventInvitation;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

use function Illuminate\Support\defer;

class CreateEvent
{
    /**
     * Maakt een uitnodiging, net als in de app. De maker komt zelf, alle andere spelers krijgen een mail.
     * De mails gaan pas weg nadat de pagina is geladen, zodat opslaan niet hoeft te wachten.
     *
     * @param  array{title: string, date: Carbon, end_date: Carbon|null, description: string|null, body: string|null}  $details
     */
    public function __invoke(User $creator, array $details): Event
    {
        $event = DB::transaction(function () use ($creator, $details): Event {
            $event = Event::create([
                'user_id' => $creator->id,
                'title' => $details['title'],
                'description' => $details['description'],
                'body' => $this->toHtml($details['body'] ?? ''),
                'date' => $details['date'],
                'end_date' => $details['end_date'],
                'private' => true,
            ]);

            EventAttendance::query()->create([
                'event_id' => $event->id,
                'user_id' => $creator->id,
                'status' => AttendanceStatus::Attending->value,
            ]);

            return $event;
        });

        $invitees = User::role('member')->notBanned()->whereKeyNot($creator->id)->get();
        defer(fn () => Notification::sendNow($invitees, new EventInvitation($event, $creator)));

        return $event;
    }

    /**
     * Gewone tekst wordt alinea's in HTML, zoals de app dat ook doet.
     */
    private function toHtml(string $text): string
    {
        $paragraphs = preg_split('/\R{2,}/', trim($text)) ?: [];

        return collect($paragraphs)
            ->filter()
            ->map(fn (string $paragraph): string => '<p>'.nl2br(e(trim($paragraph)), false).'</p>')
            ->implode('');
    }
}
