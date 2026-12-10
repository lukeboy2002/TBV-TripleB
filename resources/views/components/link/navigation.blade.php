@props(['active' => false, 'icon' => null])

@php
    $classes = 'flex items-center gap-2 rounded-2xl px-3 py-2 text-sm font-semibold transition '
        . ($active ? 'bg-blue/15 text-blue' : 'text-muted hover:bg-panel2 hover:text-slate-100');
@endphp

<a wire:navigate {{ $attributes->merge(['class' => $classes]) }}>
    @if ($icon)
        <x-dynamic-component :component="'lucide-' . $icon" class="h-5 w-5"/>
    @endif
    {{ $slot }}
</a>
