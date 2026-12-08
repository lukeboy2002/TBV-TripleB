<a href="{{ route('home') }}" wire:navigate {{ $attributes->merge(['class' => 'flex items-center gap-3']) }}>
    <x-logo.icon/>
    <span class="text-xl font-extrabold tracking-tight">{{ config('app.name') }}</span>
</a>
