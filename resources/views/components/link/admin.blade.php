@props(['active' => false, 'icon' => null])

@php
    $classes = 'flex shrink-0 items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold whitespace-nowrap transition '
        . ($active
            ? 'bg-blue/15 text-blue'
            : 'bg-panel2 text-slate-200 hover:bg-slate-700 lg:bg-transparent lg:hover:bg-panel2');
@endphp

<a wire:navigate {{ $attributes->merge(['class' => $classes]) }}>
    @if ($icon)
        <x-dynamic-component :component="'lucide-' . $icon" class="h-5 w-5 shrink-0"/>
    @endif
    <span>{{ $slot }}</span>
</a>
