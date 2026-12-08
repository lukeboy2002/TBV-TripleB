<section {{ $attributes->merge(['class' => 'w-full overflow-hidden rounded-3xl border border-slate-700 bg-panel/90']) }}>
    @if (isset($header))
        <div class="px-4 pt-4">
            <x-heading.side>{{ $header }}</x-heading.side>
        </div>
    @endif

    <div class="px-4 pb-4 {{ isset($header) ? '' : 'pt-4' }}">
        {{ $slot }}
    </div>

    @if (isset($footer))
        <div class="border-t border-slate-700 px-4 py-3">
            {{ $footer }}
        </div>
    @endif
</section>
