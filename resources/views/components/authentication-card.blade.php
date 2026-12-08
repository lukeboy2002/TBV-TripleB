<div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-ink">
    <div>
        {{ $logo }}
    </div>

    <div class="w-full sm:max-w-md mt-6 rounded-3xl border border-slate-700 bg-panel/90 p-5 overflow-hidden">
        {{ $slot }}
    </div>
</div>
