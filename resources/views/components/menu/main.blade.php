<x-link.navigation href="{{ route('home') }}" :active="request()->routeIs('home')" icon="home">
    {{ __('Home') }}
</x-link.navigation>

<x-link.navigation href="{{ route('team') }}" :active="request()->routeIs('team')" icon="users">
    {{ __('Team') }}
</x-link.navigation>

<x-link.navigation href="{{ route('games') }}" :active="request()->routeIs('games')" icon="dices">
    Stand
</x-link.navigation>

<x-link.navigation href="{{ route('albums.index') }}" :active="request()->routeIs('albums.*')" icon="images">
    {{ __('Images') }}
</x-link.navigation>

{{-- Blog staat (voorlopig) niet in het menu --}}

@hasanyrole('member|admin')
<x-link.navigation href="{{ route('events.index') }}" :active="request()->routeIs('events.*')" icon="calendar-days">
    {{ __('Events') }}
</x-link.navigation>
@endhasanyrole