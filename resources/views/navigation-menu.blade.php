@php
    $user = auth()->user();

    // Hoofdmenu (desktop in de kopbalk, mobiel in de onderbalk / "Meer")
    $mainLinks = [
        ['route' => 'home', 'active' => 'home', 'label' => __('Home'), 'icon' => 'house'],
        ['route' => 'team', 'active' => 'team', 'label' => __('Team'), 'icon' => 'users'],
        ['route' => 'games', 'active' => 'games', 'label' => 'Stand', 'icon' => 'trophy'],
        ['route' => 'albums.index', 'active' => 'albums.*', 'label' => __('Images'), 'icon' => 'images'],
        // Blog staat (voorlopig) niet in het menu; de pagina's en routes bestaan nog wel.
    ];

    if ($user?->hasAnyRole(['member', 'admin'])) {
        $mainLinks[] = ['route' => 'events.index', 'active' => 'events.*', 'label' => __('Events'), 'icon' => 'calendar-days'];
    }
@endphp

<div x-data="{ more: false }" @keydown.escape.window="more = false">
    {{-- Kopbalk --}}
    <header class="sticky top-0 z-30 border-b border-slate-700 bg-ink/95 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-4 lg:px-6">
            <a href="{{ route('home') }}" wire:navigate class="flex shrink-0 items-center gap-3">
                <x-logo.icon/>
                <span class="text-xl font-extrabold tracking-tight">{{ config('app.name') }}</span>
            </a>

            {{-- Desktopmenu --}}
            <nav class="hidden items-center gap-1 lg:flex">
                @foreach ($mainLinks as $link)
                    @php $isActive = request()->routeIs($link['active']); @endphp
                    <a href="{{ route($link['route']) }}" wire:navigate
                        @class([
                            'flex items-center gap-2 rounded-2xl px-3 py-2 text-sm font-semibold transition',
                            'bg-blue/15 text-blue' => $isActive,
                            'text-muted hover:bg-panel2 hover:text-slate-100' => ! $isActive,
                        ])>
                        <x-dynamic-component :component="'lucide-' . $link['icon']" class="h-4 w-4"/>
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="flex items-center gap-2">
                @auth
                    <x-dropdown align="right" width="60">
                        <x-slot name="trigger">
                            <button type="button" aria-label="{{ __('Manage Account') }}"
                                    class="flex rounded-full focus:outline-none focus:ring-2 focus:ring-blue">
                                <img class="h-11 w-11 shrink-0 rounded-full border border-slate-700 object-cover"
                                     src="{{ $user->profile_photo_url }}"
                                     alt="{{ $user->username }}"/>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <div class="px-4 pt-3 pb-2">
                                <div class="font-bold">{{ $user->username }}</div>
                                <div class="text-xs text-muted">{{ __('Manage Account') }}</div>
                            </div>

                            <x-dropdown-link href="{{ route('profile.show') }}">
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            <x-menu.user/>

                            <form method="POST" action="{{ route('logout') }}" x-data>
                                @csrf
                                <x-dropdown-link href="{{ route('logout') }}" @click.prevent="$root.submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <a href="{{ route('login') }}" wire:navigate
                       class="rounded-2xl bg-blue px-4 py-2.5 text-sm font-bold shadow-lg shadow-blue/20 hover:bg-sky-400">
                        {{ __('Login') }}
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" wire:navigate aria-label="{{ __('Register') }}" title="{{ __('Register') }}"
                           class="hidden rounded-2xl bg-panel2 p-3 text-slate-300 hover:bg-slate-700 sm:flex">
                            <x-lucide-user-plus class="h-5 w-5"/>
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </header>

    {{-- Onderbalk op mobiel, zoals in de app --}}
    @php
        $tabs = [
            ['route' => 'home', 'active' => 'home', 'label' => __('Home'), 'icon' => 'house'],
            ['route' => 'team', 'active' => 'team', 'label' => __('Team'), 'icon' => 'users'],
            ['route' => 'games', 'active' => 'games', 'label' => 'Stand', 'primary' => true],
            ['route' => 'albums.index', 'active' => 'albums.*', 'label' => __('Images'), 'icon' => 'images'],
        ];
        $moreLinks = collect($mainLinks)->reject(fn ($link) => in_array($link['route'], array_column($tabs, 'route')));
        $moreActive = $moreLinks->contains(fn ($link) => request()->routeIs($link['active']));
        // "Meer" alleen tonen als er iets in staat
        $showMore = $moreLinks->isNotEmpty() || (! $user && Route::has('register'));
    @endphp

    <nav class="fixed inset-x-0 bottom-0 z-30 border-t border-slate-700 bg-ink/95 px-3 pt-3 pb-[max(1.25rem,env(safe-area-inset-bottom))] backdrop-blur lg:hidden">
        <div @class(['mx-auto grid max-w-md items-end', 'grid-cols-5' => $showMore, 'grid-cols-4' => ! $showMore])>
            @foreach ($tabs as $tab)
                @php $isActive = request()->routeIs($tab['active']); @endphp
                @if ($tab['primary'] ?? false)
                    <a href="{{ route($tab['route']) }}" wire:navigate
                       class="flex flex-col items-center gap-1 text-xs font-semibold {{ $isActive ? 'text-blue' : 'text-slate-200' }}">
                        <span @class([
                            '-mt-9 flex h-16 w-16 items-center justify-center rounded-full border-4 border-ink shadow-xl transition active:scale-95',
                            'bg-blue shadow-blue/40' => $isActive,
                            'bg-gradient-to-br from-white via-slate-300 to-slate-700 shadow-black/40' => ! $isActive,
                        ])>
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-white text-lg font-black text-slate-900">8</span>
                        </span>
                        <span>{{ $tab['label'] }}</span>
                    </a>
                @else
                    <a href="{{ route($tab['route']) }}" wire:navigate
                        @class(['flex flex-col items-center gap-1 text-xs', 'text-blue' => $isActive, 'text-muted hover:text-slate-200' => ! $isActive])>
                        <x-dynamic-component :component="'lucide-' . $tab['icon']" class="h-6 w-6"/>
                        <span>{{ $tab['label'] }}</span>
                    </a>
                @endif
            @endforeach

            @if ($showMore)
            <button type="button" @click="more = true"
                @class(['flex flex-col items-center gap-1 text-xs', 'text-blue' => $moreActive, 'text-muted hover:text-slate-200' => ! $moreActive])>
                <x-lucide-ellipsis class="h-6 w-6"/>
                <span>{{ __('More') }}</span>
            </button>
            @endif
        </div>
    </nav>

    {{-- "Meer"-paneel op mobiel --}}
    <div x-show="more" x-cloak class="fixed inset-0 z-40 lg:hidden">
        <div class="absolute inset-0 bg-black/60" @click="more = false" x-transition.opacity></div>
        <div x-show="more"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="translate-y-full"
             x-transition:enter-end="translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="translate-y-0"
             x-transition:leave-end="translate-y-full"
             class="absolute inset-x-0 bottom-0 mx-auto max-w-md rounded-t-3xl border-t border-slate-700 bg-panel px-4 pt-4 pb-[max(1.5rem,env(safe-area-inset-bottom))]">
            <div class="mx-auto mb-4 h-1.5 w-12 rounded-full bg-slate-600"></div>
            <div class="grid gap-2">
                @foreach ($moreLinks as $link)
                    @php $isActive = request()->routeIs($link['active']); @endphp
                    <a href="{{ route($link['route']) }}" wire:navigate @click="more = false"
                        @class([
                            'flex items-center gap-3 rounded-2xl px-4 py-3 font-semibold',
                            'bg-blue/15 text-blue' => $isActive,
                            'bg-panel2 text-slate-100 hover:bg-slate-700' => ! $isActive,
                        ])>
                        <x-dynamic-component :component="'lucide-' . $link['icon']" class="h-5 w-5"/>
                        {{ $link['label'] }}
                    </a>
                @endforeach

                @guest
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" wire:navigate
                           class="flex items-center gap-3 rounded-2xl bg-panel2 px-4 py-3 font-semibold hover:bg-slate-700">
                            <x-lucide-user-plus class="h-5 w-5"/>
                            {{ __('Register') }}
                        </a>
                    @endif
                @endguest
            </div>
        </div>
    </div>
</div>
