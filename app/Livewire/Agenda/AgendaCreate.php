<?php

namespace App\Livewire\Agenda;

use App\Actions\Agenda\CreateEvent;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Livewire\Attributes\Validate;
use Livewire\Component;

/**
 * Nieuwe uitnodiging in de agenda. Zelfde formulier en teksten als in de app.
 */
class AgendaCreate extends Component
{
    #[Validate('required|string|max:255', as: 'titel')]
    public string $title = '';

    #[Validate('required|date|after:now', as: 'datum')]
    public string $date = '';

    #[Validate('nullable|date|after:date', as: 'einddatum')]
    public ?string $endDate = null;

    #[Validate('nullable|string|max:255', as: 'korte omschrijving')]
    public ?string $description = null;

    #[Validate('nullable|string|max:5000', as: 'tekst')]
    public ?string $body = null;

    public function mount(): void
    {
        $this->date = now()->next('Wednesday')->setTime(19, 30)->format('Y-m-d\TH:i');
    }

    public function save(CreateEvent $createEvent): void
    {
        $this->validate();

        $event = $createEvent(auth()->user(), [
            'title' => $this->title,
            'date' => Carbon::parse($this->date),
            'end_date' => $this->endDate ? Carbon::parse($this->endDate) : null,
            'description' => $this->description ?: null,
            'body' => $this->body,
        ]);

        $this->redirectRoute('agenda.show', $event, navigate: true);
    }

    public function render(): View
    {
        return view('livewire.agenda.agenda-create');
    }
}
