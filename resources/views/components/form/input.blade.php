@props([
    'disabled' => false,
    'icon' => null  // Pass a custom icon name (e.g., 'user', 'mail', etc.) to use with Lucide icons
])

<div class="relative w-full">
    <div class="absolute inset-y-0 start-0 flex items-center ps-4 pointer-events-none">
        @if ($icon)
            @php
                $componentName = 'lucide-' . $icon;
            @endphp
            <x-dynamic-component :component="$componentName" class="h-5 w-5 text-muted"/>
        @endif
    </div>
    <input {{ $disabled ? 'disabled' : '' }}
            {!! $attributes->merge(['class' => 'block w-full rounded-2xl border border-slate-700 bg-panel2 py-3 text-slate-100 placeholder:text-muted focus:border-blue focus:outline-none focus:ring-0 [color-scheme:dark] ' . ($icon ? 'ps-11 pe-4' : 'px-4')]) !!} />
</div>
