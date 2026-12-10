<x-link.navigation href="{{ route('home') }}" :active="request()->routeIs('home')" icon="home">
    {{ __('Home') }}
</x-link.navigation>

<x-link.navigation href="{{ route('team') }}" :active="request()->routeIs('team')" icon="users">
    {{ __('Team') }}
</x-link.navigation>

<x-link.navigation href="{{ route('games') }}" :active="request()->routeIs('games')" icon="dices">
    Stand
</x-link.navigation>

{{-- Afbeeldingen staat (voorlopig) niet in het menu --}}

{{-- Blog staat (voorlopig) niet in het menu --}}

@hasanyrole('member|admin')
<x-link.navigation href="{{ route('agenda.index') }}" :active="request()->routeIs('agenda.*')" icon="calendar-days">
    Agenda
</x-link.navigation>
@endhasanyrole