<x-app-layout title="Stand">

    <x-heading.main>Stand</x-heading.main>
    <livewire:games.player-stats/>

    <h2 class="mt-8 mb-3 font-bold">Laatste wedstrijden</h2>
    <livewire:games.games-index/>
    <x-slot name="side">
        <div class="flex flex-col gap-6">
            <livewire:games.cup-winner/>
            <livewire:games.latest-game/>
        </div>
    </x-slot>
</x-app-layout>