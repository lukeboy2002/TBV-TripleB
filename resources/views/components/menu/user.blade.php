@php
    $user = auth()->user();
    // Categorie, uitnodigen, nieuw spel en nieuw event staan niet meer in het menu:
    // spellen en events worden in de app gemaakt. De pagina's en routes bestaan nog wel.
    $showMenuBorders = $user?->hasRole('admin');
@endphp

@if($showMenuBorders)
    <div class="my-2 border-t border-slate-700"></div>
@endif
@role('admin')
<x-dropdown-link
        href="{{ route('roles.index') }}">
    {{ __('Roles') }}
</x-dropdown-link>
<x-dropdown-link
        href="{{ route('users.index') }}">
    {{ __('Users') }}
</x-dropdown-link>
@endrole

{{-- Album en post maken staan (voorlopig) niet in het menu, net als Afbeeldingen en Blog --}}

@if($showMenuBorders)
    <div class="my-2 border-t border-slate-700"></div>
@endif