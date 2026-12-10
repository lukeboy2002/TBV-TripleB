@props(['color', 'active' => false])

@php
    $baseColors = match ($color) {
        'blue' => 'bg-blue-500/15 text-blue-300',
        'gray' => 'bg-gray-500/15 text-gray-300',
        'red' => 'bg-red-500/15 text-red-300',
        'green' => 'bg-green-500/15 text-green-300',
        'yellow' => 'bg-yellow-500/15 text-yellow-300',
        'indigo' => 'bg-indigo-500/15 text-indigo-300',
        'purple' => 'bg-purple-500/15 text-purple-300',
        'pink' => 'bg-pink-500/15 text-pink-300',
        default => 'bg-orange-500/15 text-orange-300',
    };

    $activeColors = match ($color) {
        'blue' => 'bg-blue-500/15 text-blue-300 border-blue-500',
        'gray' => 'bg-gray-500/15 text-gray-300 border-gray-500',
        'red' => 'bg-red-500/15 text-red-300 border-red-500',
        'green' => 'bg-green-500/15 text-green-300 border-green-500',
        'yellow' => 'bg-yellow-500/15 text-yellow-300 border-yellow-500',
        'indigo' => 'bg-indigo-500/15 text-indigo-300 border-indigo-500',
        'purple' => 'bg-purple-500/15 text-purple-300 border-purple-500',
        'pink' => 'bg-pink-500/15 text-pink-300 border-pink-500',
        default => 'bg-orange-500/15 text-orange-300 border-orange-500',
    };

    $color = $active ? $activeColors : $baseColors;
@endphp

<button type="button" {{ $attributes->merge(['class' => "$color text-xs font-semibold px-4 py-1 rounded-r-xl border border-transparent"]) }}>
    {{ $slot }}
</button>