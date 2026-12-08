@props(['title' => ''])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark bg-ink">
<head>
    @include('layouts.partials.head', ['title' => $title])
</head>
<body class="min-h-screen bg-ink font-sans text-slate-100 antialiased">
<div class="mx-auto flex min-h-dvh max-w-md flex-col justify-center px-5 py-10">
    {{ $slot }}
</div>

@stack('modals')
@stack('scripts')
@livewireScripts
</body>
</html>
