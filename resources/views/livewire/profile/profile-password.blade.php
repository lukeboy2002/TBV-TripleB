<section class="rounded-3xl border border-slate-700 bg-panel/90 p-4 sm:p-5">
    <h2 class="font-bold">Wachtwoord wijzigen</h2>
    <p class="mb-4 text-xs text-muted">Je nieuwe wachtwoord geldt meteen voor de site én de app.</p>

    <form wire:submit="save" class="space-y-4">
        @include('livewire.profile.partials.password-input', ['id' => 'current-password', 'model' => 'current_password', 'label' => 'Huidig wachtwoord', 'autocomplete' => 'current-password'])
        <div class="grid gap-4 sm:grid-cols-2">
            @include('livewire.profile.partials.password-input', ['id' => 'new-password', 'model' => 'password', 'label' => 'Nieuw wachtwoord', 'autocomplete' => 'new-password'])
            @include('livewire.profile.partials.password-input', ['id' => 'new-password-confirmation', 'model' => 'password_confirmation', 'label' => 'Nieuw wachtwoord (nog een keer)', 'autocomplete' => 'new-password'])
        </div>

        <div class="flex items-center justify-end gap-3">
            <p x-data="{ shown: false }" x-on:password-saved.window="shown = true; setTimeout(() => shown = false, 2000)" x-show="shown" x-cloak x-transition class="text-sm text-green-400">Wachtwoord gewijzigd</p>
            <button type="submit" wire:loading.attr="disabled" class="rounded-2xl bg-blue px-5 py-3 text-sm font-bold shadow-lg shadow-blue/20 hover:bg-sky-400 disabled:opacity-60">Wachtwoord wijzigen</button>
        </div>
    </form>
</section>
