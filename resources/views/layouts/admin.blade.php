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

    <section class="mx-auto max-w-6xl px-4 py-6 lg:px-6">
        <div class="grid gap-6 lg:grid-cols-[14rem_minmax(0,1fr)]">
            <!-- Beheermenu: op mobiel horizontaal te scrollen, op desktop een zijkolom -->
            <aside class="lg:sticky lg:top-24 lg:self-start">
                <nav class="-mx-4 flex gap-2 overflow-x-auto px-4 pb-1 lg:mx-0 lg:flex-col lg:overflow-visible lg:rounded-3xl lg:border lg:border-slate-700 lg:bg-panel/90 lg:p-3">
                    <x-menu.admin/>
                </nav>
            </aside>

            <div class="min-w-0">
                @if (isset($side))
                    <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_18rem]">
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
            </div>
        </div>
    </section>
</div>

@stack('modals')
@stack('scripts')
@livewireScripts
</body>
</html>
