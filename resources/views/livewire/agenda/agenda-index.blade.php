{{-- Zelfde pagina en teksten als de agenda in de app --}}
@use(App\Enums\AttendanceStatus)
<div class="mx-auto max-w-2xl">
    <div class="mb-4 flex items-center justify-between">
        <h1 class="text-2xl font-black tracking-tight">Agenda</h1>
        <a href="{{ route('agenda.create') }}" wire:navigate class="rounded-2xl bg-blue px-4 py-2.5 text-sm font-bold shadow-lg shadow-blue/20 hover:bg-sky-400">+ Uitnodiging</a>
    </div>

    <div class="space-y-3">
        @forelse ($this->events as $event)
            @php($myStatus = $this->myStatus($event))
            @php($counts = $this->countsFor($event))
            <a href="{{ route('agenda.show', $event) }}" wire:navigate wire:key="event-{{ $event->id }}"
               class="flex gap-4 rounded-3xl border border-slate-700 bg-panel/90 p-4 hover:border-slate-500">
                <div class="flex h-16 w-14 shrink-0 flex-col items-center justify-center self-start rounded-2xl bg-panel2">
                    <span class="text-xs font-semibold text-muted uppercase">{{ $event->date->translatedFormat('M') }}</span>
                    <span class="text-2xl font-black tabular-nums">{{ $event->date->format('j') }}</span>
                </div>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-lg font-bold">{{ $event->title }}</p>
                    <p class="text-sm text-muted">{{ ucfirst($event->date->translatedFormat('l · H:i')) }}</p>
                    <div class="mt-2 flex flex-wrap gap-1.5 text-xs font-semibold">
                        <span class="rounded-full bg-emerald-500/15 px-2 py-0.5 text-emerald-300" title="Komen">✓ {{ $counts['attending'] }} komen</span>
                        <span class="rounded-full bg-amber-400/15 px-2 py-0.5 text-amber-200" title="Misschien">? {{ $counts['maybe'] }} misschien</span>
                        <span class="rounded-full bg-red-500/15 px-2 py-0.5 text-red-300" title="Komen niet">✕ {{ $counts['not_attending'] }} niet</span>
                        <span class="rounded-full border border-slate-700 px-2 py-0.5 text-muted" title="Nog niet gereageerd">… {{ $counts['not_responded'] }} open</span>
                    </div>
                    <p @class([
                        'mt-1 text-sm font-semibold',
                        'text-emerald-400' => $myStatus === AttendanceStatus::Attending,
                        'text-amber-300' => $myStatus === AttendanceStatus::Maybe,
                        'text-red-400' => $myStatus === AttendanceStatus::NotAttending,
                        'text-blue' => $myStatus === null,
                    ])>{{ $myStatus?->label() ?? 'Geef aan of je komt ›' }}</p>
                </div>
            </a>
        @empty
            <p class="rounded-3xl border border-slate-700 bg-panel p-6 text-center text-muted">Er staat nog niets in de agenda.</p>
        @endforelse
    </div>
</div>
