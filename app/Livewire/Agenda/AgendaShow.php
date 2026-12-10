<?php

namespace App\Livewire\Agenda;

use App\Enums\AttendanceStatus;
use App\Models\Event;
use App\Models\EventAttendance;
use App\Models\User;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;

/**
 * Eén uitnodiging uit de agenda: aangeven of je komt en zien wie er komt.
 * Zelfde pagina en teksten als in de app.
 */
class AgendaShow extends Component
{
    #[Locked]
    public int $eventId;

    public function mount(Event $event): void
    {
        $this->eventId = $event->id;
    }

    #[Computed]
    public function event(): Event
    {
        return Event::query()->with('user')->findOrFail($this->eventId);
    }

    /**
     * @return Collection<int, EventAttendance>
     */
    #[Computed]
    public function attendances(): Collection
    {
        return $this->event->attendances()->with('user.profile')->get();
    }

    /**
     * Spelers die nog niets hebben laten weten.
     *
     * @return Collection<int, User>
     */
    #[Computed]
    public function notResponded(): Collection
    {
        return User::role('member')->notBanned()
            ->whereNotIn('id', $this->attendances->pluck('user_id'))
            ->with('profile')
            ->orderBy('username')
            ->get();
    }

    public function myStatus(): ?AttendanceStatus
    {
        return AttendanceStatus::tryFrom((string) $this->attendances->firstWhere('user_id', auth()->id())?->status);
    }

    public function respond(string $status): void
    {
        EventAttendance::query()->updateOrCreate(
            ['event_id' => $this->eventId, 'user_id' => auth()->id()],
            ['status' => AttendanceStatus::from($status)->value],
        );

        unset($this->attendances, $this->notResponded);
    }

    public function render()
    {
        return view('livewire.agenda.agenda-show');
    }
}
