<?php

namespace App\Livewire\Agenda;

use App\Enums\AttendanceStatus;
use App\Models\Event;
use App\Models\User;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;

/**
 * Agenda: komende uitnodigingen met wie er komt. Zelfde pagina en teksten als in de app.
 * Uitnodigingen maken gebeurt in de app.
 */
class AgendaIndex extends Component
{
    /**
     * @return Collection<int, Event>
     */
    #[Computed]
    public function events(): Collection
    {
        return Event::query()
            ->where(fn ($query) => $query
                ->where('date', '>=', now()->startOfDay())
                ->orWhere('end_date', '>=', now()))
            ->orderBy('date')
            ->with('attendances:id,event_id,user_id,status')
            ->get();
    }

    /**
     * Spelers: rol member en niet geblokkeerd (gelijk aan de app).
     *
     * @return Collection<int, int>
     */
    #[Computed]
    public function playerIds(): Collection
    {
        return User::role('member')->notBanned()->pluck('id');
    }

    /**
     * Aantallen per antwoord, plus spelers die nog niet gereageerd hebben.
     *
     * @return array{attending: int, maybe: int, not_attending: int, not_responded: int}
     */
    public function countsFor(Event $event): array
    {
        $respondedIds = $event->attendances->pluck('user_id');

        return [
            'attending' => $event->attendances->where('status', AttendanceStatus::Attending->value)->count(),
            'maybe' => $event->attendances->where('status', AttendanceStatus::Maybe->value)->count(),
            'not_attending' => $event->attendances->where('status', AttendanceStatus::NotAttending->value)->count(),
            'not_responded' => $this->playerIds->diff($respondedIds)->count(),
        ];
    }

    public function myStatus(Event $event): ?AttendanceStatus
    {
        return AttendanceStatus::tryFrom((string) $event->attendances->firstWhere('user_id', auth()->id())?->status);
    }

    public function render()
    {
        return view('livewire.agenda.agenda-index');
    }
}
