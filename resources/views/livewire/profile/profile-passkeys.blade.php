<section x-data="{
        busy: false,
        error: null,
        async add() {
            this.error = null;
            this.busy = true;
            try {
                const optionsJSON = await $wire.registerOptions();
                if (! optionsJSON) { return; }
                const passkey = await window.startRegistration({ optionsJSON });
                await $wire.store(JSON.stringify(passkey));
            } catch (exception) {
                this.error = window.passkeyErrorMessage(exception, 'Passkey maken');
            } finally {
                this.busy = false;
            }
        },
    }" class="rounded-3xl border border-slate-700 bg-panel/90 p-4 sm:p-5">
    <h2 class="font-bold">Passkeys</h2>
    <p class="mb-3 text-xs text-muted">Inloggen met je vingerafdruk of gezicht. Een passkey werkt op de site én in de app.</p>

    @forelse ($this->passkeys as $passkey)
        <div wire:key="passkey-{{ $passkey->id }}" class="flex items-center gap-3 border-b border-slate-700/70 py-2.5 text-sm last:border-0">
            <svg class="h-5 w-5 shrink-0 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="8" cy="15" r="4"/><path d="m10.8 12.2 9.2-9.2M17 6l3 3M14 9l2 2"/></svg>
            <span class="min-w-0 flex-1">
                <span class="block truncate font-semibold">{{ $passkey->name }}</span>
                <span class="text-xs text-muted">{{ $passkey->last_used_at ? 'Laatst gebruikt '.$passkey->last_used_at->diffForHumans() : 'Nog niet gebruikt' }}</span>
            </span>
            <button type="button" wire:click="delete({{ $passkey->id }})" wire:confirm="Passkey '{{ $passkey->name }}' verwijderen? Hij werkt dan niet meer op de site en in de app."
                    class="rounded-full px-3 py-1.5 text-sm font-semibold text-red-300 hover:bg-red-500/10">Verwijderen</button>
        </div>
    @empty
        <p class="py-1 text-sm text-slate-300">Je hebt nog geen passkey.</p>
    @endforelse

    <form x-on:submit.prevent="add" class="mt-3 flex gap-2">
        <label for="passkey-name" class="sr-only">Naam van de passkey</label>
        <input wire:model="name" id="passkey-name" type="text" placeholder="Naam, bijv. Mijn iPhone" maxlength="255"
               class="min-w-0 flex-1 rounded-2xl border border-slate-700 bg-panel2 px-4 py-2.5 text-sm text-slate-100 placeholder:text-muted focus:border-blue focus:outline-none focus:ring-0">
        <button type="submit" x-bind:disabled="busy" class="shrink-0 rounded-2xl bg-blue px-4 py-2.5 text-sm font-bold hover:bg-sky-400 disabled:opacity-60">
            <span x-text="busy ? 'Bezig…' : 'Toevoegen'">Toevoegen</span>
        </button>
    </form>
    @error('name') <p class="mt-2 text-sm text-red-400">{{ $message }}</p> @enderror
    <p x-show="error" x-text="error" x-cloak class="mt-2 text-sm text-red-400"></p>
</section>
