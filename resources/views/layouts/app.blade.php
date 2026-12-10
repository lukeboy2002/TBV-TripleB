@props(['title' => ''])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark bg-ink">
<head>
    @include('layouts.partials.head', ['title' => $title])
</head>
<body class="min-h-screen bg-ink font-sans text-slate-100 antialiased">
<x-banner/>

<div class="min-h-screen pb-28 lg:pb-10">
    @livewire('navigation-menu')

    @if (isset($hero))
        <div class="mx-auto max-w-6xl px-4 pt-5 lg:px-6">
            <div class="overflow-hidden rounded-3xl border border-slate-700 shadow-xl">
                {{ $hero }}
            </div>
        </div>
    @endif

    <section class="mx-auto max-w-6xl px-4 py-6 lg:px-6">
        @if (isset($side))
            <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_20rem]">
                <main class="flex min-w-0 flex-col">
                    {{ $slot }}
                </main>
                <aside class="flex flex-col gap-5">
                    {{ $side }}
                </aside>
            </div>
        @else
            <main>
                {{ $slot }}
            </main>
        @endif
    </section>
</div>

@stack('modals')
@stack('scripts')
@livewireScripts
</body>
</html>
