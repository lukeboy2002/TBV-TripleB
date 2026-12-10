<section class="rounded-3xl border border-slate-700 bg-panel/90 p-4 sm:p-5">
    <h2 class="font-bold">Browsersessies</h2>
    <p class="mb-3 text-xs text-muted">Hier ben je ingelogd, op de site en in de app. Kwijt of niet vertrouwd? Log dan overal anders uit.</p>

    @forelse ($sessions as $session)
        <div wire:key="session-{{ $loop->index }}" class="flex items-center gap-3 border-b border-slate-700/70 py-2.5 text-sm last:border-0">
            <svg class="h-5 w-5 shrink-0 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                @if ($session->mobile)
                    <rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2"/>
                @else
                    <rect x="2" y="4" width="20" height="13" rx="2"/><path d="M8 21h8M12 17v4"/>
                @endif
            </svg>
            <span class="min-w-0 flex-1">
                <span class="block truncate font-semibold">{{ $session->device }}</span>
                <span class="text-xs text-muted">{{ $session->ip }} · @if ($session->current)<span class="font-semibold text-green-400">dit apparaat</span>@else {{ $session->last_active }}@endif</span>
            </span>
        </div>
    @empty
        <p class="py-1 text-sm text-slate-300">Geen sessies gevonden.</p>
    @endforelse

    @if ($confirming)
        <form wire:submit="logoutOtherSessions" class="mt-3 space-y-3 rounded-2xl bg-panel2/60 p-4">
            <p class="text-sm text-slate-200">Bevestig eerst met je wachtwoord.</p>
            @include('livewire.profile.partials.password-input', ['id' => 'sessions-password', 'model' => 'password', 'label' => 'Wachtwoord', 'autocomplete' => 'current-password'])
            <div class="flex flex-wrap justify-end gap-2">
                <button type="button" wire:click="cancel" class="rounded-2xl border border-slate-700 bg-panel2 px-5 py-3 text-sm font-bold text-slate-200 hover:bg-slate-700">Annuleren</button>
                <button type="submit" class="rounded-2xl bg-blue px-5 py-3 text-sm font-bold shadow-lg shadow-blue/20 hover:bg-sky-400">Overal anders uitloggen</button>
            </div>
        </form>
    @else
        <div class="mt-3 flex items-center justify-end gap-3">
            <p x-data="{ shown: false }" x-on:sessions-closed.window="shown = true; setTimeout(() => shown = false, 2500)" x-show="shown" x-cloak x-transition class="text-sm text-green-400">Overal anders uitgelogd</p>
            <button type="button" wire:click="ask" class="rounded-2xl border border-slate-700 bg-panel2 px-5 py-3 text-sm font-bold text-slate-200 hover:bg-slate-700">Overal anders uitloggen</button>
        </div>
    @endif
</section>
