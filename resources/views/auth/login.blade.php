<x-guest-layout title="Inloggen">
    <div class="mb-8 flex flex-col items-center text-center">
        <a href="{{ route('home') }}" wire:navigate aria-label="Naar de homepage">
            <img class="h-20 w-auto" src="{{ asset('storage/assets/TripleB_white.png') }}" alt="TripleB">
        </a>
        <h1 class="mt-4 text-3xl font-black tracking-tight">TripleB</h1>
        <p class="text-muted">Billiards with friends</p>
    </div>

    @session('status')
        <p class="mb-4 rounded-2xl border border-green-500/40 bg-green-500/10 p-3 text-sm text-green-300">{{ $value }}</p>
    @endsession

    <form method="POST" action="{{ route('login') }}" x-data="{ busy: false }" x-on:submit="busy = true" class="space-y-4 rounded-3xl border border-slate-700 bg-panel p-5">
        @csrf

        <div>
            <label for="username" class="mb-1 block text-sm font-semibold text-slate-300">Gebruikersnaam of e-mailadres</label>
            <input id="username" name="username" type="text" value="{{ old('username') }}" autocomplete="username" autocapitalize="none" autocorrect="off" spellcheck="false" required autofocus
                   class="w-full rounded-2xl border border-slate-700 bg-panel2 px-4 py-3 text-slate-100 placeholder:text-muted focus:border-blue focus:outline-none focus:ring-0">
            @error('username') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <div class="mb-1 flex items-center justify-between">
                <label for="password" class="block text-sm font-semibold text-slate-300">Wachtwoord</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" wire:navigate class="text-xs font-semibold text-blue hover:text-sky-300">Vergeten?</a>
                @endif
            </div>
            <div x-data="{ visible: false }" class="relative">
                <input id="password" name="password" x-bind:type="visible ? 'text' : 'password'" type="password" autocomplete="current-password" required
                       class="w-full rounded-2xl border border-slate-700 bg-panel2 py-3 pr-12 pl-4 text-slate-100 focus:border-blue focus:outline-none focus:ring-0">
                <button type="button" x-on:click="visible = ! visible"
                        x-bind:aria-label="visible ? 'Wachtwoord verbergen' : 'Wachtwoord tonen'" aria-label="Wachtwoord tonen"
                        class="absolute inset-y-0 right-0 flex w-12 items-center justify-center text-muted hover:text-slate-200">
                    <svg x-show="! visible" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                    <svg x-show="visible" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 3l18 18M10.6 5.1A10.8 10.8 0 0 1 12 5c6.5 0 10 7 10 7a17.6 17.6 0 0 1-3.2 4.1M6.6 6.6C3.7 8.4 2 12 2 12s3.5 7 10 7c1.9 0 3.6-.6 5-1.5M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
                </button>
            </div>
            @error('password') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <label class="flex items-center gap-2 text-sm text-slate-300">
            <input id="remember" name="remember" type="checkbox" checked class="h-4 w-4 rounded border-slate-600 bg-panel2 accent-blue">
            Ingelogd blijven
        </label>

        <button type="submit" x-bind:disabled="busy"
                class="flex w-full items-center justify-center gap-2 rounded-2xl bg-blue py-4 font-bold shadow-lg shadow-blue/20 hover:bg-sky-400 disabled:opacity-60">
            <span x-text="busy ? 'Bezig…' : 'Inloggen'">Inloggen</span>
        </button>

        <p class="text-center text-xs text-muted">Je logt hier en in de app in met hetzelfde account.</p>
    </form>

    {{-- Inloggen met een passkey (dezelfde als in de app) --}}
    <div x-data="{
            busy: false,
            error: null,
            async login() {
                this.error = null;
                this.busy = true;
                this.$refs.remember.value = document.getElementById('remember')?.checked ? 1 : 0;
                this.error = await window.loginWithPasskey(this.$refs.form, this.$refs.response, @js(route('passkeys.authentication_options')));
                this.busy = this.error === null;
            },
        }" class="mt-4">
        <form x-ref="form" method="POST" action="{{ route('passkeys.login') }}">
            @csrf
            <input type="hidden" name="remember" value="1" x-ref="remember">
            <input type="hidden" name="start_authentication_response" x-ref="response">
        </form>

        <button type="button" x-on:click="login" x-bind:disabled="busy"
                class="flex w-full items-center justify-center gap-2 rounded-2xl border border-slate-600 bg-panel py-4 font-bold text-slate-100 hover:bg-panel2 disabled:opacity-60">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="8" cy="15" r="4"/><path d="m10.8 12.2 9.2-9.2M17 6l3 3M14 9l2 2"/></svg>
            <span x-text="busy ? 'Bezig…' : 'Inloggen met passkey'">Inloggen met passkey</span>
        </button>

        @php $passkeyMessage = session('authenticatePasskey::message') ?? session('loginMessage'); @endphp
        <p x-show="error" x-text="error" x-cloak class="mt-2 text-center text-sm text-red-400"></p>
        @if ($passkeyMessage)
            <p x-show="! error" class="mt-2 text-center text-sm text-red-400">{{ $passkeyMessage }}</p>
        @endif
    </div>
</x-guest-layout>
