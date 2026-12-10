<section class="rounded-3xl border border-red-500/30 bg-panel/90 p-4 sm:p-5">
    <h2 class="font-bold">Account verwijderen</h2>
    <p class="text-xs text-muted">Je account verdwijnt van de site en uit de app, met je wedstrijden, punten en antwoorden in de agenda. Dit kan niet ongedaan worden.</p>

    @if ($confirming)
        <form wire:submit="deleteAccount" class="mt-3 space-y-3 rounded-2xl border border-red-500/30 bg-red-500/10 p-4">
            <p class="text-sm text-slate-100">Weet je het zeker? Bevestig met je wachtwoord.</p>
            @include('livewire.profile.partials.password-input', ['id' => 'delete-password', 'model' => 'password', 'label' => 'Wachtwoord', 'autocomplete' => 'current-password'])
            <div class="flex flex-wrap justify-end gap-2">
                <button type="button" wire:click="cancel" class="rounded-2xl border border-slate-700 bg-panel2 px-5 py-3 text-sm font-bold text-slate-200 hover:bg-slate-700">Annuleren</button>
                <button type="submit" class="rounded-2xl bg-red-500 px-5 py-3 text-sm font-bold text-white hover:bg-red-400">Account definitief verwijderen</button>
            </div>
        </form>
    @else
        <div class="mt-3 flex justify-end">
            <button type="button" wire:click="ask" class="rounded-2xl px-5 py-3 text-sm font-bold text-red-400 hover:bg-red-500/10">Account verwijderen</button>
        </div>
    @endif
</section>
