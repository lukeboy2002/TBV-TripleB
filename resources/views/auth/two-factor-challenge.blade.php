{{-- Tweede stap van inloggen: zelfde stap en teksten als in de app --}}
<x-guest-layout title="Inloggen">
    <div class="mb-8 flex flex-col items-center text-center">
        <a href="{{ route('home') }}" wire:navigate aria-label="Naar de homepage">
            <img class="h-20 w-auto" src="{{ asset('storage/assets/TripleB_white.png') }}" alt="TripleB">
        </a>
        <h1 class="mt-4 text-3xl font-black tracking-tight">TripleB</h1>
        <p class="text-muted">Billiards with friends</p>
    </div>

    <form method="POST" action="{{ route('two-factor.login') }}" x-data="{ recovery: @js($errors->has('recovery_code')), busy: false }" x-on:submit="busy = true"
          class="space-y-4 rounded-3xl border border-slate-700 bg-panel p-5">
        @csrf

        <div>
            <h2 class="font-bold">Tweestapsverificatie</h2>
            <p class="text-sm text-muted" x-show="! recovery">Vul de code in die je authenticator-app nu laat zien.</p>
            <p class="text-sm text-muted" x-show="recovery" x-cloak>Vul één van je herstelcodes in.</p>
        </div>

        <div x-show="! recovery">
            <label for="code" class="mb-1 block text-sm font-semibold text-slate-300">Code</label>
            <input id="code" name="code" type="text" inputmode="numeric" autocomplete="one-time-code" autofocus x-ref="code" x-bind:disabled="recovery"
                   class="w-full rounded-2xl border border-slate-700 bg-panel2 px-4 py-3 font-mono tracking-widest text-slate-100 focus:border-blue focus:outline-none focus:ring-0">
            @error('code') <p class="mt-1 text-sm text-red-400">Deze code klopt niet. Probeer de nieuwste code uit je app.</p> @enderror
        </div>

        <div x-show="recovery" x-cloak>
            <label for="recovery_code" class="mb-1 block text-sm font-semibold text-slate-300">Herstelcode</label>
            <input id="recovery_code" name="recovery_code" type="text" autocomplete="one-time-code" autocapitalize="none" autocorrect="off" spellcheck="false" x-ref="recovery_code" x-bind:disabled="! recovery"
                   class="w-full rounded-2xl border border-slate-700 bg-panel2 px-4 py-3 font-mono text-slate-100 focus:border-blue focus:outline-none focus:ring-0">
            @error('recovery_code') <p class="mt-1 text-sm text-red-400">Deze herstelcode klopt niet.</p> @enderror
        </div>

        <button type="submit" x-bind:disabled="busy" class="flex w-full items-center justify-center gap-2 rounded-2xl bg-blue py-4 font-bold shadow-lg shadow-blue/20 hover:bg-sky-400 disabled:opacity-60">
            <span x-text="busy ? 'Bezig…' : 'Inloggen'">Inloggen</span>
        </button>

        <div class="flex items-center justify-between text-sm">
            <a href="{{ route('login') }}" class="font-semibold text-muted hover:text-slate-200">‹ Terug</a>
            <button type="button" class="font-semibold text-blue"
                    x-on:click="recovery = ! recovery; $nextTick(() => (recovery ? $refs.recovery_code : $refs.code).focus())"
                    x-text="recovery ? 'Code uit de app gebruiken' : 'Herstelcode gebruiken'">Herstelcode gebruiken</button>
        </div>
    </form>
</x-guest-layout>
