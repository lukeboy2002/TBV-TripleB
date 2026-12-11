{{-- Profielfoto, gelijk aan x-avatar in de app: eigen foto, anders de standaardfoto (members/…), anders initialen --}}
@props(['user', 'size' => 'h-10 w-10'])

@php
    $path = $user->profile_photo_path ?? $user->profile?->image_path;
@endphp

@if ($path)
    <img src="{{ asset('storage/'.ltrim($path, '/')) }}" alt="{{ $user->displayName() }}" {{ $attributes->class(['shrink-0 rounded-full object-cover object-top', $size]) }}>
@else
    <span {{ $attributes->class(['flex shrink-0 items-center justify-center rounded-full bg-panel2 text-sm font-bold text-muted', $size]) }}>
        {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->username, 0, 2)) }}
    </span>
@endif
