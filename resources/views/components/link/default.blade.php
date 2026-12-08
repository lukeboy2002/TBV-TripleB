@props(['icon' => ''])

<a wire:navigate {{ $attributes->merge(['class' => 'flex items-center text-sm font-semibold text-blue hover:text-sky-300 focus:outline-none focus:underline']) }}>
    @if($icon)
        <x-dynamic-component :component="'lucide-' . $icon" class="mr-1 h-4 w-4"/>
    @endif
    {{ $slot }}
</a>
