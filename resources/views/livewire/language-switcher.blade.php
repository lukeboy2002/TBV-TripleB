<div class="relative inline-block text-left">
    <x-dropdown align="right" width="48">
        <x-slot name="trigger">
            <button class="flex items-center rounded-2xl bg-panel2 px-3 py-2.5 text-sm font-semibold hover:bg-slate-700 focus:outline-none">
                @if($locale === 'nl')
                    🇳🇱 <span class="ml-1.5 uppercase text-slate-200">NL</span>
                @else
                    🇬🇧 <span class="ml-1.5 uppercase text-slate-200">EN</span>
                @endif
            </button>
        </x-slot>

        <x-slot name="content">
            <div class="py-1">
                <button wire:click="switchLanguage('nl')"
                        class="block w-full px-4 py-2.5 text-start text-sm font-medium text-slate-200 transition hover:bg-panel2 hover:text-blue focus:bg-panel2 focus:text-blue focus:outline-none">
                    🇳🇱 <span class="ml-2">Nederlands</span>
                </button>
                <button wire:click="switchLanguage('en')"
                        class="block w-full px-4 py-2.5 text-start text-sm font-medium text-slate-200 transition hover:bg-panel2 hover:text-blue focus:bg-panel2 focus:text-blue focus:outline-none">
                    🇬🇧 <span class="ml-2">English</span>
                </button>
            </div>
        </x-slot>
    </x-dropdown>
</div>

<script>
(function () {
    if (window.__langSwitchListenerAdded) return;
    window.__langSwitchListenerAdded = true;

    window.addEventListener('language-changed', function () {
        // Slight delay to ensure session is written before reload
        setTimeout(function () {
            if (document.startViewTransition) {
                document.startViewTransition(() => window.location.reload());
            } else {
                window.location.reload();
            }
        }, 50);
    });
})();
</script>
